
@extends('case-manager.layouts.master')
@section('style')
    <style>
  iframe{
    height:660px !important
  }
  </style>
@endsection
@section('content')

@endsection
@section('script')
   <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js"></script>
   <script>
    let type = '{{ $type }}'
    if (type == 1) {
        Calendly.initInlineWidget({
            url: 'https://calendly.com/stevelowecfp/estateshield-financial-consultation'
        });

    } else {
        Calendly.initInlineWidget({
            url: 'https://calendly.com/d/cphz-22x-x32/estateshield-legal-consultation'
        });
    }
</script>


@endsection
