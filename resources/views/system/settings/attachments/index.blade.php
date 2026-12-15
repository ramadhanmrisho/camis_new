@extends('layouts.app', ['activePage' => 'attachments', 'menuParent' => 'settings', 'titlePage' => __('Departments')])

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
                <h4 class="card-title">{{ __('Attachments') }}</h4>
              </div>
              <div class="card-body">

                  <div class="row">
                    <div class="col-12 text-right">
                    </div>
                  </div>
                    <div class="row">
                      <div class="col-12 text-right">
                        <a href="{{ route('attachments.create') }}" class="btn btn-sm btn-rose">{{ __('Add Attachment') }}</a>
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
                        {{ __('Scope') }}
                      </th>
                      <th class="desktop">
                        {{ __('Status') }}
                      </th>
                        <th class="text-right desktop">
                          {{ __('Actions') }}
                        </th>
                    </thead>
                    <tbody>
                      @foreach($attachments as $attachment)
                        <tr>
                          <td>
                            {{ $attachment->name }}
                          </td>
                          <td>
                            {{ $attachment->description }}
                          </td>
                          <td>
                            {{ $attachment->scope }}
                          </td>
                          <td>
                            {{ $attachment->status }}
                          </td>



                            <td class="td-actions text-right">
                              @if($attachment->editable_status=='True')
                              <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('attachments.edit', $attachment) }}" data-original-title="" title="">
                                <i class="material-icons">edit</i>
                                <div class="ripple-container"></div>
                              </a>

                                <form action="{{ route('attachments.destroy', $attachment) }}" method="post">
                                  @csrf
                                  @method('delete')
                                <button type="button" class="btn btn-danger btn-link" data-original-title="" title="" onclick="confirm('{{ __("Are you sure you want to delete this Attachment?") }}') ? this.parentElement.submit() : ''">
                                  <i class="material-icons">close</i>
                                  <div class="ripple-container"></div>
                                </button>
                                </form>
                                @endif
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
        searchPlaceholder: "Search Attachment",
      },
      "columnDefs": [
        { "orderable": false, "targets": 3 },
      ],
    });
  });
</script>
@endpush
