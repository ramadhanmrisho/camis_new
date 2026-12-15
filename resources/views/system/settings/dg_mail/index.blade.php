@extends('layouts.app', ['activePage' => 'wcf_dg_mail', 'menuParent' => 'settings', 'titlePage' => __('WCF DG MAIL')])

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
                <h4 class="card-title">{{ __('WCF DG MAIL') }}</h4>
              </div>
              <div class="card-body">

                  <div class="row">
                    <div class="col-12 text-right">
                    </div>
                  </div>
                    <div class="row">
                      <div class="col-12 text-right">
                        <a href="{{ route('wcf_dg_mail.create') }}" class="btn btn-sm btn-rose">{{ __('Add Mail') }}</a>
                      </div>
                    </div>
                <div class="table-responsive m-0 w-100" id="roles-table" style="overflow: hidden;">
                  <table id="datatables" class="table table-striped table-no-bordered table-hover" style="display:none">
                    <thead class="text-primary">
                      <th class="desktop">
                          {{ __('Mail') }}
                      </th>
                      <th class="desktop">
                        {{ __('Created At') }}
                      </th>
                      <th class="desktop">
                        {{ __('Status') }}
                      </th>
                        <th class="text-right desktop">
                          {{ __('Actions') }}
                        </th>
                    </thead>
                    <tbody>
                      @foreach($wcf_dg_mails as $wcf_dg_mail)
                        <tr>
                          <td>
                            {{ $wcf_dg_mail->mail }}
                          </td>
                          <td>
                            {{ $wcf_dg_mail->created_at }}
                          </td>
                          <td>
                            {{ $wcf_dg_mail->status }}
                          </td>

                            <td class="td-actions text-right">

                              <a rel="tooltip" class="btn btn-success btn-link" href="{{ route('wcf_dg_mail.edit', $wcf_dg_mail->id) }}" data-original-title="" title="">
                                <i class="material-icons">edit</i>
                                <div class="ripple-container"></div>
                              </a>

                                {{--<form action="{{ route('attachments.destroy', $mail) }}" method="post">
                                  @csrf
                                  @method('delete')
                                <button type="button" class="btn btn-danger btn-link" data-original-title="" title="" onclick="confirm('{{ __("Are you sure you want to delete this Mail?") }}') ? this.parentElement.submit() : ''">
                                  <i class="material-icons">close</i>
                                  <div class="ripple-container"></div>
                                </button>
                                </form>--}}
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
        searchPlaceholder: "Search Email",
      },
      "columnDefs": [
        { "orderable": false, "targets": 3 },
      ],
    });
  });
</script>
@endpush
