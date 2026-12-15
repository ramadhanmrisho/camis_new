@can('user-management')
@extends('layouts.app', ['activePage' => 'role-management', 'menuParent' => 'laravel', 'titlePage' => __('Role Management')])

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
                            <h4 class="card-title">Permissions for {{ $role_name }}</h4>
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
                                        <a href="{{ route('role.index') }}" class="btn btn-sm btn-rose">{{ __('Back to list') }}</a>
                                    </div>
                                </div>
                            @endcan
                                <form method="post" action="{{ route('assign_permission') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('post')
                                    <input  type="hidden" id="role" name="role" value="{{$role_name}}">
                            <div class="table-responsive m-0 w-100" id="roles-table" style="overflow: hidden;">
                                <table class="table">
                                    <thead class="text-warning">
                                    <th class="desktop">No.</th>
                                    <th class="desktop">Permission</th>
                                    <th class="desktop">Description</th>
                                    <th class="text-right desktop">Action</th>
                                    </thead>
                                    <tbody>
                                    @foreach($permissions as $permission)
                                        <tr>
                                            <td>{{$permission->id}}</td>
                                            <td>{{$permission->name}}</td>
                                            <td>{{$permission->description}}</td>
                                            <td>
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox" value="{{$permission->id}}" name="permission[]"

                                                        @foreach($role_permissions as $permitted)
                                                        @if($permitted->permission_id == $permission->id) checked=checked
                                                        @endif
                                                        @endforeach
                                                        >
                                                        <span class="form-check-sign">
                                                      <span class="check"></span>
                                                    </span>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                    </tbody>
                                </table>
                            </div>
                                    <button  class="btn btn-info btn-fill"  >Set Permission(s)</button>
                                </form>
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
                    searchPlaceholder: "Search roles",
                },
                "columnDefs": [
                    { "orderable": false, "targets": 3 },
                ],
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/core-js/2.4.1/core.js"></script>

@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
