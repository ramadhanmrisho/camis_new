@can('user-management')
@extends('layouts.app', ['activePage' => 'workflow-management', 'menuParent' => 'laravel', 'titlePage' => __('WorkFlow Assignment')])
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header card-header-rose card-header-icon">
                            <div class="card-icon">
                                <i class="material-icons">recent_actors</i>
                            </div>
                            <h4 class="card-title">{{ __('WorkFlow Assignment') }}</h4>
                        </div>
                        <div class="card-body">
                            @can('create', App\Role::class)
                                <div class="row">
                                    <div class="col-12 text-right">
                                    </div>
                                </div>
                            @endcan
                            @can('create', App\User::class)
                                <div class="row">
                                    <div class="col-12 text-right">
                                    {{--    <a href="{{ route('role.create') }}" class="btn btn-sm btn-rose">{{ __('Add Role') }}</a>
                                    --}}</div>
                                </div>
                            @endcan
                            <div class="table-responsive m-0 w-100" id="roles-table" style="overflow: hidden;">
                                <table id="datatables" class="table table-striped table-no-bordered table-hover" style="display:none">
                                    <thead class="text-primary">
                                    <th class="desktop">
                                        {{ __('Name') }}
                                    </th>
                                    <th class="desktop">
                                        {{ __('Description') }}
                                    </th>
                                    <th class="desktop">
                                        {{ __('WorkFlow Assigned') }}
                                    </th>
                                    @can('manage-users', App\User::class)
                                        <th class="text-right desktop">
                                            {{ __('Actions') }}
                                        </th>
                                    @endcan
                                    </thead>
                                    <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>
                                                {{ $role->role->name }}
                                            </td>
                                            <td>
                                                {{ $role->role->description }}
                                            </td>
                                            <td>
                                                @foreach($workflow_assignment as $item)
                                                    @if($item->role_id == $role->role->id)
                                                        {{ $item->workflow->name }},
                                                    @else

                                                    @endif
                                                @endforeach
                                            </td>
                                            @can('manage-users', App\User::class)
                                                <td class="td-actions text-right">
                                                    <a  rel="tooltip" id="permission" class="btn btn-success btn-link" href="{{route('workflow_assignment',['id'=>$role->role->id])}}" {{--data-toggle="modal" data-target="#permissionModal" data-name="{{$role->name}}" data-role1="{{ $role->id }}"--}} >
                                                        <i class="material-icons">settings</i>
                                                        <div class="ripple-container"></div>
                                                    </a>
                                                    @can('update', $role)
                                                        <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('role.edit', $role) }}" data-original-title="" title="">
                                                            <i class="material-icons">edit</i>
                                                            <div class="ripple-container"></div>
                                                        </a>
                                                    @endcan
                                                </td>
                                            @endcan
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('js')
    <script>
        $(document).on('click', '#permission', function() {
            document.getElementById("role").value = ($(this).data('role1'));
            $('#name').text($(this).data('name'));
        });

    </script>
    <script>
        $(document).ready(function() {
            $('#datatables').fadeIn(1100);
            $('#datatables').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search",
                },
                "columnDefs": [
                    { "orderable": false, "targets": 3 },
                ],
            });
        });
    </script>
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
