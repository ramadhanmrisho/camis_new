<?php
use App\Models\RequestedDocument;
?>
<div class="sidebar" data-color="azure" data-background-color="azure" data-image="{{ asset('material') }}/img/tz.jpg">

  <!--
    Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

    Tip 2: you can also add an image using data-image tag
-->
  <div class="logo">


    <a href="#" class="simple-text logo-normal ml-4">
      {{ __('APPEAL MANAGEMENT') }}

    </a>
  </div>
  <div class="sidebar-wrapper">
    <div class="user">
      <div class="photo">
        <img src="{{ auth()->user()->profilePicture() }}" />
      </div>
      <div class="user-info">
        <a data-toggle="collapse" href="#collapseExample" class="username">
          <span>
            {{ auth()->user()->first_name.' '.auth()->user()->last_name }}
            <b class="caret"></b>
          </span>
            <span>
              {{ auth()->user()->role->name }}
            </span>
        </a>
        <div class="collapse" id="collapseExample">
          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('profile.edit') }}">
                <span class="sidebar-mini"> MP </span>
                <span class="sidebar-normal"> My Profile </span>
              </a>
            </li>
            {{--<li class="nav-item">
              <a class="nav-link" href="#">
                <span class="sidebar-mini"> S </span>
                <span class="sidebar-normal"> Settings </span>
              </a>
            </li>--}}
          </ul>
        </div>
      </div>
    </div>
    <ul class="nav">
      <li class="nav-item{{ $activePage == 'dashboard' ? ' active' : '' }}">
        <a class="nav-link" href="{{ route('home') }}">
          <i class="material-icons">dashboard</i>
            <p>{{ __('Dashboard') }}</p>
        </a>
      </li>
{{--User Management--}}
      @can('user-management')
      <li class="nav-item {{ ($menuParent == 'laravel' || $activePage == 'user-management') ? ' active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#laravelExample" {{ ($menuParent == 'laravel' || $activePage == 'dashboard') ? ' aria-expanded="true"' : '' }}>
          <i class="material-icons">manage_accounts</i>
          <p>{{ __('User Management') }}
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ ($menuParent == 'user-management' || $menuParent == 'user-management') ? ' show' : '' }}" id="laravelExample">
          <ul class="nav">

            @can('role-management')
              <li class="nav-item{{ $activePage == 'role-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('role.index') }}">
                  <span class="sidebar-mini"> RM </span>
                  <span class="sidebar-normal"> {{ __('Role Management') }} </span>
                </a>
              </li>
            @endcan
              <li class="nav-item{{ $activePage == 'user-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('user.index') }}">
                  <span class="sidebar-mini"> UM </span>
                  <span class="sidebar-normal"> {{ __('User Management') }} </span>
                </a>
              </li>
                <li class="nav-item{{ $activePage == 'workflow-management' ? ' active' : '' }}">
                  <a class="nav-link" href="{{ route('workflow.index') }}">
                    <span class="sidebar-mini"> WA </span>
                    <span class="sidebar-normal"> {{ __('WorkFlow Assignment') }} </span>
                  </a>
                </li>
          </ul>
        </div>
      </li>
      @endcan
      {{--End User Management--}}


        {{--Begin Appeal Management--}}

        <style>
            .blink_me {
                animation: blinker 1s linear infinite;
            }

            @keyframes blinker {
                50% {
                    opacity: 0;
                }
            }
        </style>
      @can('registry')
            <li class="nav-item{{ $activePage == 'Appeal Applications' ? ' active' : '' }} ">
                <a class="nav-link" href="{{ route('registry_index') }}">
                  <i class="material-icons">folder</i>
                    <p> Registry </p>
                </a>
            </li>

            <li class="nav-item{{ $activePage == 'Appeal Applications' ? ' active' : '' }} ">
                <a class="nav-link" href="{{ route('physical_index') }}">
                    <i class="material-icons">edit_calendar</i>
                    <p>All Physical Applications </p>
                </a>
            </li>
            <li class="nav-item{{ $activePage == 'Appeal Applications' ? ' active' : '' }} ">
                <a class="nav-link" href="{{ route('online_index') }}">
                    <i class="material-icons">install_desktop</i>
                    <?php

                    $total_records=\App\Models\AppealApplication::where('source','online')->get()->count();
                    ?>
                    <p>All Online Applications @if($total_records>0)<span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $total_records?></b></span> @endif</b></p>
                </a>
            </li>
        @endcan
      @can('workflow-access')
        <li class="nav-item{{ $activePage == 'appeal-application' ? ' active' : '' }} ">
            <a class="nav-link" href="{{route('appeal') }}">
                <i class="fa fa-envelope"></i>
               <?php
                $user=\Illuminate\Support\Facades\Auth::user();
                if($user->hasRole('Minister')):
                $assigned=\App\Models\Workflow::where('status','active')->where('action','create')->where('receiver_id',Auth::id())->get()->count();
                $new=\App\Models\AppealApplication::where('status','received')->get()->count();
                $total=$assigned+$new;
                ?>
                <p> Inbox & Task  <b>@if($total>0) <span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $total?></b></span> @endif</b></p>
                <?php endif;?>

                <?php
                if(!$user->hasRole('Minister')):
                $assigned=\App\Models\Workflow::where('status','active')->where('action','create')->where('receiver_id',Auth::id())->get()->count();

                ?>
                <p> Inbox & Task  <b>@if($assigned>0) <span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $assigned?></b></span> @endif</b></p>
                <?php endif;?>

            </a>
        </li>

      @endcan

        <?php
        $user=\Illuminate\Support\Facades\Auth::user();
        if($user->hasRole(['Minister','Permanent Secretary','DSS'])):
        $total=\App\Models\AppealApplication::where('status','on progress')->get()->count();
        ?>
        @can('workflow-access')
            <li class="nav-item{{ $activePage == 'Onprogress-appeal' ? ' active' : '' }} ">
                <a class="nav-link" href="{{route('onprogress') }}">
                    <i class="fa fa-list"></i>
                    <p>Appeals On Progress <b>@if($total>0) <span class="col-sm-2 btn btn-outline-success border border-success btn-round btn-sm" style="color: green"><b><?= $total?></b></span> @endif</b></p>
                </a>
            </li>

        @endcan
        <?php endif;?>
            <?php
            $user=\Illuminate\Support\Facades\Auth::user();
            $overdues=\App\Models\Workflow::where('status','active')->whereDate('deadline', '<',Date('Y-m-d'))->get()->count();
            ?>
        @can('workflow-access')
            <li class="nav-item{{ $activePage == 'overdue-appeal-application' ? ' active' : '' }} ">
                <a class="nav-link" href="{{route('overdue') }}">
                    <i class="fa fa-exclamation-triangle"></i>
                    <p>Overdue Appeal Task<b>@if($overdues>0) <span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $overdues?></b></span> @endif</b></p>
                </a>
            </li>
        @endcan


            <?php
            $total=\App\Models\AppealApplication::where('status','completed')->get()->count();
            ?>
        @can('workflow-access')
            <li class="nav-item{{ $activePage == 'Appeal-Applications' ? ' active' : '' }} ">
                <a class="nav-link" href="{{route('completedAppealIndex',['status'=>'completed'])}}" >
                    <i class="fa fa-check-square-o"></i>
                    <p>Completed Appeals<b>@if($total>0) <span class="col-sm-2 btn btn-success border border-success btn-round btn-sm" style="color: black"><b><?= $total?></b></span> @endif</b></p>
                </a>
            </li>
        @endcan



{{--        @can('workflow-access')--}}
{{--            <li class="nav-item{{ $activePage == 'overdue' ? ' active' : '' }} ">--}}
{{--                <a class="nav-link" href="{{route('appeal') }}">--}}
{{--                    <i class="fa fa-exclamation-triangle"></i>--}}
{{--                    <?php--}}
{{--                    $user=\Illuminate\Support\Facades\Auth::user();--}}
{{--                    if($user->hasRole(['Minister','Permanent Secretary','DSS'])):--}}
{{--                    $assigned=\App\Models\Workflow::where('status','active')->where('action','create')->where('receiver_id',Auth::id())->get()->count();--}}
{{--                    $new=\App\Models\AppealApplication::where('status','received')->get()->count();--}}
{{--                    $total=$assigned+$new;--}}
{{--                    ?>--}}
{{--                    <p> Overdue Task<b>@if($total>0) <span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $total?></b></span> @endif</b></p>--}}
{{--                    <?php endif;?>--}}
{{--                </a>--}}
{{--            </li>--}}
{{--        @endcan--}}

      @can('wcf-access')
        <li class="nav-item{{ $activePage == 'Appeal-Applications' ? ' active' : '' }} ">
            <?php
            $doc_request_present=RequestedDocument::where('status','approved')->first();

            if (!is_null($doc_request_present)){
                $doc_request=RequestedDocument::where('status','approved')->get()->count();
            }
            else{
                $doc_request=0;
            }
            ?>
            <a class="nav-link" href="{{route('WCFIndex') }}">
                <i class="fa fa-envelope"></i>
                <p>Inbox<b>@if($doc_request>0) <span class="blink_me col-sm-2 btn btn-outline-danger border border-danger btn-round btn-sm" style="color: red"><b><?= $doc_request?></b></span> </b>@endif</p>
            </a>
        </li>
      @endcan
        {{--End Appeal Management--}}

      {{--System Settings--}}
      @can('system-settings')
      <li class="nav-item {{ ($menuParent == 'settings' || $activePage == 'department') ? ' active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#settings" {{ ($menuParent == 'settings' || $activePage == 'department') ? ' aria-expanded="true"' : '' }}>
          <i class="material-icons">settings</i>
          <p>{{ __('System Settings') }}
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ ($menuParent == 'settings' || $menuParent == 'settings') ? ' show' : '' }}" id="settings">
          <ul class="nav">

              <li class="nav-item{{ $activePage == 'department' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('department.index') }}">
                  <span class="sidebar-mini"> D </span>
                  <span class="sidebar-normal"> {{ __('Departments') }} </span>
                </a>
              </li>

                <li class="nav-item{{ $activePage == 'attachments' ? ' active' : '' }}">
                  <a class="nav-link" href="{{ route('attachments.index') }}">
                    <span class="sidebar-mini"> A </span>
                    <span class="sidebar-normal"> {{ __('Attachments') }} </span>
                  </a>
                </li>

            <li class="nav-item{{ $activePage == 'benefit_types' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('benefit_types.index') }}">
                <span class="sidebar-mini"> BT </span>
                <span class="sidebar-normal"> {{ __('Benefit Types') }} </span>
              </a>
            </li>

            <li class="nav-item{{ $activePage == 'subject_matters' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('subject_matter.index') }}">
                <span class="sidebar-mini"> SM </span>
                <span class="sidebar-normal"> {{ __('Subject Matter') }} </span>
              </a>
            </li>

            <li class="nav-item{{ $activePage == 'wcf_dg_mail' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('wcf_dg_mail.index') }}">
                <span class="sidebar-mini"> DG </span>
                <span class="sidebar-normal"> {{ __('WCF DG Mail') }} </span>
              </a>
            </li>

            <li class="nav-item{{ $activePage == 'regions' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('regions.index') }}">
                <span class="sidebar-mini"> R </span>
                <span class="sidebar-normal"> {{ __('Regions') }} </span>
              </a>
            </li>

            <li class="nav-item{{ $activePage == 'districts' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('districts.index') }}">
                <span class="sidebar-mini"> D </span>
                <span class="sidebar-normal"> {{ __('Districts') }} </span>
              </a>
            </li>

          </ul>
        </div>
      </li>
      @endcan
      {{--System Settings--}}

{{--start sidebar sample links--}}
      {{--<li class="nav-item {{ ($menuParent == 'laravel' || $activePage == 'dashboard') ? ' active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#laravelExample" {{ ($menuParent == 'laravel' || $activePage == 'dashboard') ? ' aria-expanded="true"' : '' }}>
          <i><img style="width:25px" src="{{ asset('material') }}/img/laravel.svg"></i>
          <p>{{ __('Laravel Examples') }}
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ ($menuParent == 'dashboard' || $menuParent == 'laravel') ? ' show' : '' }}" id="laravelExample">
          <ul class="nav">
            <li class="nav-item{{ $activePage == 'profile' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('profile.edit') }}">
                <span class="sidebar-mini"> UP </span>
                <span class="sidebar-normal">{{ __('User profile') }} </span>
              </a>
            </li>
            @can('manage-users', App\User::class)
              <li class="nav-item{{ $activePage == 'role-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('role.index') }}">
                  <span class="sidebar-mini"> RM </span>
                  <span class="sidebar-normal"> {{ __('Role Management') }} </span>
                </a>
              </li>
            @endcan
            @can('manage-users', App\User::class)
              <li class="nav-item{{ $activePage == 'user-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('user.index') }}">
                  <span class="sidebar-mini"> UM </span>
                  <span class="sidebar-normal"> {{ __('User Management') }} </span>
                </a>
              </li>
            @endcan
            @can('manage-items', App\User::class)
              <li class="nav-item{{ $activePage == 'category-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('category.index') }}">
                  <span class="sidebar-mini"> CM </span>
                  <span class="sidebar-normal"> {{ __('Category Management') }} </span>
                </a>
              </li>
            @endcan
            @can('manage-items', App\User::class)
              <li class="nav-item{{ $activePage == 'tag-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('tag.index') }}">
                  <span class="sidebar-mini"> TM </span>
                  <span class="sidebar-normal"> {{ __('Tag Management') }} </span>
                </a>
              </li>
            @endcan
            @can('manage-items', App\User::class)
              <li class="nav-item{{ $activePage == 'item-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('item.index') }}">
                  <span class="sidebar-mini"> IM </span>
                  <span class="sidebar-normal"> {{ __('Item Management') }} </span>
                </a>
              </li>
            @else
              <li class="nav-item{{ $activePage == 'item-management' ? ' active' : '' }}">
                <a class="nav-link" href="{{ route('item.index') }}">
                  <span class="sidebar-mini"> IM </span>
                  <span class="sidebar-normal"> {{ __('Items') }} </span>
                </a>
              </li>
            @endcan
          </ul>
        </div>
      </li>

      <li class="nav-item {{ $menuParent == 'pages' ? 'active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#pagesExamples" {{ $menuParent == 'Pages' ? 'aria-expanded="true"' : '' }}>
          <i class="material-icons">image</i>
          <p> {{ __('Pages') }}
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse{{ $menuParent == 'pages' ? ' show' : '' }}" id="pagesExamples">
          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('page.pricing') }}">
                <span class="sidebar-mini"> P </span>
                <span class="sidebar-normal"> {{ __('Pricing') }} </span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('page.rtl-support') }}">
                <span class="sidebar-mini"> RS </span>
                <span class="sidebar-normal"> {{ __('RTL Support') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'timeline' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.timeline') }}">
                <span class="sidebar-mini"> T </span>
                <span class="sidebar-normal"> {{ __('Timeline') }} </span>
              </a>
            </li>
            <li class="nav-item ">
              <a class="nav-link" href="{{ route('page.lock') }}">
                <span class="sidebar-mini"> LSP </span>
                <span class="sidebar-normal"> {{ __('Lock Screen Page') }} </span>
              </a>
            </li>
            <li class="nav-item ">
              <a class="nav-link" href="{{ route('profile.edit') }}">
                <span class="sidebar-mini"> UP </span>
                <span class="sidebar-normal"> User Profile </span>
              </a>
            </li>
            <li class="nav-item ">
              <a class="nav-link" href="{{ route('page.error') }}">
                <span class="sidebar-mini"> E </span>
                <span class="sidebar-normal"> Error Page </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item {{ $menuParent == 'components' ? 'active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#componentsExamples" {{ $menuParent == 'components' ? 'aria-expanded="true"' : '' }}>
          <i class="material-icons">apps</i>
          <p> Components
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ $menuParent == 'components' ? ' show' : '' }}" id="componentsExamples">
          <ul class="nav">
            <li class="nav-item ">
              <a class="nav-link" data-toggle="collapse" href="#componentsCollapse">
                <span class="sidebar-mini"> MLT </span>
                <span class="sidebar-normal"> Multi Level Collapse
                  <b class="caret"></b>
                </span>
              </a>
              <div class="collapse" id="componentsCollapse">
                <ul class="nav">
                  <li class="nav-item ">
                    <a class="nav-link" href="#0">
                      <span class="sidebar-mini"> E </span>
                      <span class="sidebar-normal"> Example </span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item{{ $activePage == 'buttons' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.buttons') }}">
                <span class="sidebar-mini"> B </span>
                <span class="sidebar-normal"> {{ __('Buttons') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'grid' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.grid') }}">
                <span class="sidebar-mini"> GS </span>
                <span class="sidebar-normal"> {{ __('Grid System') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'panels' ? ' active' : '' }}">
              <a class="nav-link" href="{{ route('page.panels') }}">
                <span class="sidebar-mini"> P </span>
                <span class="sidebar-normal"> {{ __('Panels') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'sweet-alert' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.sweet-alert') }}">
                <span class="sidebar-mini"> SA </span>
                <span class="sidebar-normal"> {{ __('Sweet Alert') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'notifications' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.notifications') }}">
                <span class="sidebar-mini"> N </span>
                <span class="sidebar-normal"> {{ __('Notifications') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'icons' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.icons') }}">
                <span class="sidebar-mini"> I </span>
                <span class="sidebar-normal"> {{ __('Icons') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'typography' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.typography') }}">
                <span class="sidebar-mini"> T </span>
                <span class="sidebar-normal"> {{ __('Typography') }} </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item {{ $menuParent == 'forms' ? ' active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#formsExamples" {{ $menuParent == 'forms' ? 'aria-expanded="true"' : '' }}>
          <i class="material-icons">content_paste</i>
          <p> Forms
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ $menuParent == 'forms' ? 'show' : '' }}" id="formsExamples">
          <ul class="nav">
            <li class="nav-item{{ $activePage == 'form_regular' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.regular_forms') }}">
                <span class="sidebar-mini"> RF </span>
                <span class="sidebar-normal"> {{ __('Regular Forms') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'form_extended' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.extended_forms') }}">
                <span class="sidebar-mini"> EF </span>
                <span class="sidebar-normal"> {{ __('Extended Forms') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'form_validation' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.validation_forms') }}">
                <span class="sidebar-mini"> VF </span>
                <span class="sidebar-normal"> {{ __('Validation Forms') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'form_wizard' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.wizard_forms') }}">
                <span class="sidebar-mini"> W </span>
                <span class="sidebar-normal"> {{ __('Wizard') }} </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item {{ $menuParent == 'tables' ? 'active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#tablesExamples" {{ $menuParent == 'tables' ? 'aria-expanded="true"' : '' }}>
          <i class="material-icons">grid_on</i>
          <p> {{ __('Tables') }}
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ $menuParent == 'tables' ? 'show' : '' }}" id="tablesExamples">
          <ul class="nav">
            <li class="nav-item{{ $activePage == 'regular' ? ' active' : '' }}  ">
              <a class="nav-link" href="{{ route('page.regular_tables') }}">
                <span class="sidebar-mini"> RT </span>
                <span class="sidebar-normal"> {{ __('Regular Tables') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'extended' ? ' active' : '' }}  ">
              <a class="nav-link" href="{{ route('page.extended_tables') }}">
                <span class="sidebar-mini"> ET </span>
                <span class="sidebar-normal"> {{ __('Extended Tables') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'datatables' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.datatable_tables') }}">
                <span class="sidebar-mini"> DT </span>
                <span class="sidebar-normal"> {{ __('DataTables.net') }} </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item {{ $menuParent == 'maps' ? 'active' : '' }}">
        <a class="nav-link" data-toggle="collapse" href="#mapsExamples" {{ $menuParent == 'maps' ? 'aria-expanded="true"' : '' }}>
          <i class="material-icons">place</i>
          <p> Maps
            <b class="caret"></b>
          </p>
        </a>
        <div class="collapse {{ $menuParent == 'maps' ? 'show' : '' }}" id="mapsExamples">
          <ul class="nav">
            <li class="nav-item{{ $activePage == 'google_maps' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.google_maps') }}">
                <span class="sidebar-mini"> GM </span>
                <span class="sidebar-normal"> {{ __('Google Maps') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'fullscreen_maps' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.fullscreen_maps') }}">
                <span class="sidebar-mini"> FSM </span>
                <span class="sidebar-normal"> {{ __('Full Screen Map') }} </span>
              </a>
            </li>
            <li class="nav-item{{ $activePage == 'vector_maps' ? ' active' : '' }} ">
              <a class="nav-link" href="{{ route('page.vector_maps') }}">
                <span class="sidebar-mini"> VM </span>
                <span class="sidebar-normal"> {{ __('Vector Map') }} </span>
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item{{ $activePage == 'widgets' ? ' active' : '' }} ">
        <a class="nav-link" href="{{ route('page.widgets') }}">
          <i class="material-icons">widgets</i>
          <p> Widgets </p>
        </a>
      </li>
      <li class="nav-item{{ $activePage == 'charts' ? ' active' : '' }} ">
        <a class="nav-link" href="{{ route('page.charts') }}">
          <i class="material-icons">timeline</i>
          <p> Charts </p>
        </a>
      </li>
      <li class="nav-item{{ $activePage == 'calendar' ? ' active' : '' }} ">
        <a class="nav-link" href="{{ route('page.calendar') }}">
          <i class="material-icons">date_range</i>
          <p> Calendar </p>
        </a>
      </li>
      --}}
      {{--end  sample sidebar--}}


      {{-- <li class="nav-item">
        <a class="nav-link bg-danger" target="_blank" href="https://www.creative-tim.com/product/material-dashboard-pro-laravel">
          <i class="material-icons">shopping_cart</i>
            <p>Buy Now</p>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link bg-success" target="_blank" href="https://material-dashboard-pro-laravel.creative-tim.com/docs/getting-started/laravel-setup.html">
          <i class="material-icons">book</i>
            <p>Documentation</p>
        </a>
      </li> --}}
    </ul>
  </div>
</div>
