@extends('layouts.app', ['activePage' => 'benefit_types', 'menuParent' => 'settings', 'titlePage' => __('Benefit Types')])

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
                <h4 class="card-title">{{ __('Benefit Types') }}</h4>
              </div>
              <div class="card-body">

                  <div class="row">
                    <div class="col-12 text-right">
                    </div>
                  </div>
                    <div class="row">
                      <div class="col-12 text-right">
                        <a href="{{ route('benefit_types.create') }}" class="btn btn-sm btn-rose">{{ __('Add Benefit Type') }}</a>
                      </div>
                    </div>

                <div class="table-responsive m-0 w-100" id="roles-table" style="overflow: hidden;">
                  <table id="datatables" class="table table-striped table-no-bordered table-hover" style="display:none">
                    <thead class="text-primary">
                      <th class="desktop">
                          {{ __('Name') }}
                      </th>
                      <th class="desktop">
                          {{ __('Name_SWA') }}
                      </th>
                      <th class="desktop">
                        {{ __('Selection Type') }}
                      </th>
                      <th class="desktop">
                        {{ __('Status') }}
                      </th>

                        <th class="text-right desktop">
                          {{ __('Actions') }}
                        </th>
                    </thead>
                    <tbody>
                      @foreach($benefit_types as $benefit_type)
                        <tr>
                          <td>
                            {{ $benefit_type->name }}
                          </td>
                            <td>
                            {{ $benefit_type->name_swa }}
                          </td>
                          <td>
                            {{ $benefit_type->selection_type }}
                          </td>
                          <td>
                            {{ $benefit_type->status }}
                          </td>


                            <td class="td-actions text-right">
                              <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('benefit_types.edit', $benefit_type) }}" data-original-title="" title="">
                                <i class="material-icons">edit</i>
                                <div class="ripple-container"></div>
                              </a>
                                <form action="{{ route('benefit_types.destroy', $benefit_type) }}" method="post">
                                  @csrf
                                  @method('delete')
                                <button type="button" class="btn btn-danger btn-link" data-original-title="" title="" onclick="confirm('{{ __("Are you sure you want to delete this Benefit Type?") }}') ? this.parentElement.submit() : ''">
                                  <i class="material-icons">close</i>
                                  <div class="ripple-container"></div>
                                </button>
                                </form>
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



@endsection

@push('js')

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
        searchPlaceholder: "Search Benefit Type",
      },
      "columnDefs": [
        { "orderable": false, "targets": 3 },
      ],
    });
  });
</script>
@endpush
