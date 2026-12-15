<style>
    .appeal-header-emblem {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        max-width: 100%;
        height: 100px;
        padding: 8px;
        background-color: #dce1e6;
        border-radius: 50%;
    }

    .appeal-header-emblem img {
        max-width: 100%;
        object-fit: contain;
    }
</style>
<div class="row" style="margin:0; padding:10px; background-color: #0564b5;">
    <div class="col-sm-2" align="right">
        <span class="appeal-header-emblem">
            <img src="{{ asset('material').'/img/arm.png' }}" height="70" alt="{{ __('Tanzania coat of arms') }}">
        </span>
    </div>
    <div class="col-sm-8">
        <h5 class="text-center font-weight-bold" style="color: aliceblue;font-family: 'Cambria' ">{{ trans('apply.republic', [], $headerLocale ?? null) }}</h5>
        <h6 class="text-center font-weight-bold" style="color: aliceblue; font-family: 'Bell MT'">{{ trans('apply.prime', [], $headerLocale ?? null) }}</h6>
        <h5 class="text-center " style="color:aliceblue; font-family: 'Cambria'">
            {{ $headerTitle ?? "Mfumo wa Kushughulikia Rufaa za Wanachama wa Mfuko wa Fidia kwa Wafanyakazi[WCF]" }}
        </h5>
    </div>
    <div class="col-sm-2">
        <span class="appeal-header-emblem">
            <img src="{{ asset('material').'/img/pmo1.png' }}" height="90" alt="{{ __("Prime Minister's Office emblem") }}">
        </span>

    </div>

</div>
<style>
    .flag-strip {
        height: 2px;
        width: 100%;
        background: linear-gradient(
            90deg,
            #1eb53a 0%   30%,   /* green  */
            #fcd116 30%  38%,   /* yellow */
            #000000 38%  46%,   /* black  */
            #fcd116 46%  54%,   /* yellow */
            #00a3dd 54%  100%   /* blue   */
        );
    }
    </style>
<div class="flag-strip"></div>

<div style="height: 2px; background-color: #f7eb4d" class="hiddenx"></div>
<div style="height: 4px; background-color: black" class="hiddenx"></div>
<div style="height: 2px; background-color: #f7eb4d" class="hiddenx"></div>
