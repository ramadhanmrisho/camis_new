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
                <h4 class="card-title">{{ __('Roles and Permissions') }}</h4>
              </div>
              <div class="card-body">
                  <div class="row">
                    <div class="col-12 text-right">
                    </div>
                  </div>

                    <div class="row">
                      <div class="col-12 text-right">
                        <a href="{{ route('role.create') }}" class="btn btn-sm btn-rose">{{ __('Add Role') }}</a>
                      </div>
                    </div>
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
                        {{ __('Permission Assigned') }}
                      </th>
                        <th class="text-right desktop">
                          {{ __('Actions') }}
                        </th>
                    </thead>
                    <tbody>
                      @foreach($roles as $role)
                        <tr>
                          <td>
                            {{ $role->name }}
                          </td>
                          <td>
                            {{ $role->description }}
                          </td>
                          <td>
                            @foreach($role_permission as $item)
                              @if($item->role_id == $role->id)
                                {{ $item->permission->name }},
                                @else

                                @endif
                              @endforeach
                          </td>
                            <td class="td-actions text-right">
                              <a  rel="tooltip" id="permission" class="btn btn-success btn-link" href="{{route('permission',['id'=>$role->id])}}" {{--data-toggle="modal" data-target="#permissionModal" data-name="{{$role->name}}" data-role1="{{ $role->id }}"--}} >
                                <i class="material-icons">settings</i>
                                <div class="ripple-container"></div>
                              </a>
                                <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('role.edit', $role) }}" data-original-title="" title="">
                                  <i class="material-icons">edit</i>
                                  <div class="ripple-container"></div>
                                </a>
                            </td>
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

  <!-- Classic Modal -->
  <div class="modal fade" id="permissionModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form method="post" action="{{ route('assign_permission') }}" enctype="multipart/form-data">
          @csrf
          @method('post')
        <div class="modal-header">
          <h4 class="modal-title">Set Permissions to
            <label for="id"> </label>
            <b id="name" name="name" ></b>
          </h4>

          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
            <i class="material-icons">clear</i>
          </button>
        </div>
        <div class="modal-body">
          <p>
            <input  type="hidden" id="role" name="role">
          </p>
            <div class="col-lg-12 col-md-12">
                <div class=" table-responsive">
                  <table class="table table-hover">
                    <thead class="text-warning">
                    <th>No.</th>
                    <th>Permission</th>
                    <th>Description</th>
                    <th>Action</th>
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
                            <input class="form-check-input" type="checkbox" value="{{$permission->id}}" name="permission[]" >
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
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-link">Set Permission</button>
          <button type="button" class="btn btn-danger btn-link" data-dismiss="modal">Close</button>
        </div>
      </form>
      </div>
    </div>
  </div>
  <!--  End Modal -->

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
@endpush
@else
    @component('errors.unauthorized')
    @endcomponent
@endcan
