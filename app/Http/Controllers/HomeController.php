<?php
/*

=========================================================
* Argon Dashboard PRO - v1.0.0
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard-pro-laravel
* Copyright 2018 Creative Tim (https://www.creative-tim.com) & UPDIVISION (https://www.updivision.com)

* Coded by www.creative-tim.com & www.updivision.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

*/
namespace App\Http\Controllers;
use App\Models\AppealApplication;

class HomeController extends Controller
{
    private const STAGES = [
        'registered' => ['Registered', 'Registered', 'info'],
        'pending-hearing' => ['Pending Hearing', 'Pending Hearing', 'warning'],
        'heard' => ['Heard', 'Heard', 'primary'],
        'determined' => ['Determined', 'Determined', 'danger'],
        'completed' => ['Decision Communicated', 'Completed', 'success'],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $counts = AppealApplication::query()->selectRaw('stages, COUNT(*) AS total')
            ->groupBy('stages')->pluck('total', 'stages');
        $total = (int) $counts->sum();
        $stages = [];
        foreach (self::STAGES as $key => [$stage, $label, $color]) {
            $stages[$key] = ['label' => $label, 'color' => $color, 'count' => (int) ($counts[$stage] ?? 0)];
        }

        $other = $total - array_sum(array_column($stages, 'count'));
        if ($other > 0) {
            $stages['other'] = ['label' => 'Other stages', 'color' => 'secondary', 'count' => $other];
        }

        $today = now();
        $start = $today->copy()->startOfYear()->addMonths(6);
        if ($today->lt($start)) {
            $start->subYear();
        }
        $end = $start->copy()->addYear();
        $columns = ['created_at', 'heard_date', 'decision_date'];
        $activity = [];
        foreach ($columns as $column) {
            $query = AppealApplication::query();
            $monthExpression = $query->getConnection()->getDriverName() === 'pgsql'
                ? "TO_CHAR($column, 'YYYY-MM')"
                : "SUBSTR($column, 1, 7)";
            $activity[$column] = $query
                ->where($column, '>=', $start)->where($column, '<', $end)
                ->selectRaw("$monthExpression AS activity_month, COUNT(*) AS total")
                ->groupByRaw($monthExpression)->pluck('total', 'activity_month');
        }

        $quarters = array_fill(0, 4, [0, 0, 0]);
        $months = [];
        $series = [[], [], []];
        for ($index = 0; $index < 12; $index++) {
            $month = $start->copy()->addMonths($index);
            $months[] = $month->format('M');
            foreach ($columns as $position => $column) {
                $count = (int) ($activity[$column][$month->format('Y-m')] ?? 0);
                $series[$position][] = $month->lte($today) ? $count : null;
                $quarters[intdiv($index, 3)][$position] += $count;
            }
        }

        return view('pages.dashboard', [
            'stages' => $stages,
            'total' => $total,
            'financialYear' => $start->year . '/' . $end->year,
            'quarters' => $quarters,
            'months' => $months,
            'series' => $series,
        ]);
    }

    public function appeals(string $stage)
    {
        $this->authorize('workflow-access');
        abort_unless($stage === 'all' || $stage === 'other' || isset(self::STAGES[$stage]), 404);

        $appeals = AppealApplication::with('applicant:id,first_name,middle_name,last_name');
        if ($stage === 'other') {
            $appeals->where(function ($query) {
                $query->whereNull('stages')->orWhereNotIn('stages', array_column(self::STAGES, 0));
            });
        } elseif ($stage !== 'all') {
            $appeals->where('stages', self::STAGES[$stage][0]);
        }

        return view('pages.dashboard-appeals', [
            'title' => self::STAGES[$stage][1] ?? ($stage === 'other' ? 'Other stages' : 'All appeals'),
            'appeals' => $appeals->latest('created_at')->latest('id')->paginate(25, [
                'id', 'appeal_number', 'applicant_id', 'review_number', 'stages', 'created_at', 'heard_date', 'decision_date',
            ]),
        ]);
    }
}
