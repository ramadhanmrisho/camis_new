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

use App\Msdgapi;

use App\Notifications\AppealApplicationReceived;
use App\Notifications\ApplicationNotification;
use App\Permission;
use App\Role;
use App\RoleHasPermission;
use App\Tag;
use App\Item;
use App\Category;
use App\User;
use Carbon\Carbon;
use App\Http\Requests\ItemRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use PDF;

use Illuminate\Support\Facades\App;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Item::class);

    }

    /**
     * Display a listing of the items
     *
     * @param \App\Item  $model
     * @return \Illuminate\View\View
     */
public function testsms(){
    return self::sendsms('0735998384','Ombi linashughulikiwa');
}

    public static function sendsms($phone_number, $remark)
    {
        return Msdgapi::sendSMS($phone_number, $remark);
    }

    public function testmail(){
   $ip = env('API_IP');
   $port = env('API_PORT');

   dd($ip.':'.$port);
    $data = [
            'reference'=>'Appeal/001/bx/300',
        ];

        //$toEmail = User::where('role_id',6)->with('role')->get();
        //dd($toEmail);

        /*$users = User::whereHas('role',function ($query){
            $query->with('role_permission');
        })->get();*/

       // $users=Permission::with('rolehaspermission',)->get();
       // dd($users->permission_id);
        /*$users = array();
        foreach ($toEmail as $item){
            $users[] = array($item['email'] );
        }*/

        /*$users = User::with(['permission'])
            ->whereHas('permission',function($query){
                return $query->whereIn('name',['user-management']);
            });*/
        $role = RoleHasPermission::all();

        dd($role);


        Notification::route('mail', $toEmail)->notify(new AppealApplicationReceived($data));
        return redirect()->route('item.index')->withStatus(__('Sent'));

    }


    public function wc6(){

        $data = [
            'name'=>'Alfred Chunga',
            'address'=>'P.O Box 5 Dodoma',
            'claim_number'=>'Appeal/008/008/2022',
            'reason'=>'Sijaridhika na Malipo yangu',
            'summary'=>'Summary of aggrieved',
            'date'=>'22/08/2022'
        ];

        $pdf = \PDF::loadView('system.pdf.wc6_form', ['data'=>$data]);
       // $pdf->setOption('enable-javascript', true);
        //$pdf->setOption('javascript-delay', 2000);
        //$pdf->setOption('no-stop-slow-scripts', true);
        //$pdf->setOption('disable-smart-shrinking' , true);
        //$pdf->setWatermarkImage(public_path('src/law.png'));
        return $pdf->stream();

       // return view('system.pdf.wc6_form');
    }


    public function index(Item $model)
    {

        return view('items.index', ['items' => $model->with(['tags', 'category'])->get()]);
    }

    /**
     * Show the form for creating a new item
     *
     * @param  \App\Tag $tagModel
     * @param  \App\Category $categoryModel
     * @return \Illuminate\View\View
     */
    public function create(Tag $tagModel, Category $categoryModel)
    {
        return view('items.create', [
            'tags' => $tagModel->get(['id', 'name']),
            'categories' => $categoryModel->get(['id', 'name'])
        ]);
    }

    /**
     * Store a newly created item in storage
     *
     * @param  \App\Http\Requests\ItemRequest  $request
     * @param  \App\Item  $model
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ItemRequest $request, Item $model)
    {
        $item = $model->create($request->merge([
            'picture' => $request->photo->store('pictures', 'public'),
            'show_on_homepage' => $request->show_on_homepage ? 1 : 0,
            'options' => $request->options ? $request->options : null,
            'date' => $request->date ? Carbon::parse($request->date)->format('Y-m-d') : null
        ])->all());
        $item->tags()->sync($request->get('tags'));

        return redirect()->route('item.index')->withStatus(__('Item successfully created.'));
    }

    /**
     * Show the form for editing the specified item
     *
     * @param  \App\Item  $item
     * @param  \App\Tag   $tagModel
     * @param  \App\Category $categoryModel
     * @return \Illuminate\View\View
     */
    public function edit(Item $item, Tag $tagModel, Category $categoryModel)
    {
        return view('items.edit', [
            'item' => $item->load('tags'),
            'tags' => $tagModel->get(['id', 'name']),
            'categories' => $categoryModel->get(['id', 'name'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Itemuest  $request
     * @param  \App\Item  $item
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ItemRequest $request, Item $item)
    {
        $item->update(
            $request->merge([
                'picture' => $request->photo ? $request->photo->store('pictures', 'public') : null,
                'show_on_homepage' => $request->show_on_homepage ? 1 : 0,
                'options' => $request->options ? $request->options : null,
                'date' => $request->date ? Carbon::parse($request->date)->format('Y-m-d') : null
            ])->except([$request->hasFile('photo') ? '' : 'picture'])
        );

        $item->tags()->sync($request->get('tags'));

        return redirect()->route('item.index')->withStatus(__('Item successfully updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Item  $item
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('item.index')->withStatus(__('Item successfully deleted.'));
    }
}
