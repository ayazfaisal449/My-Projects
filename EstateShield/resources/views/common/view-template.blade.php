<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        body{
            color: #000000;
        }
        .logo img {
            width: 100px;
        }
        th, td {
            border: 1px solid #ccc !important;
            padding: 10px;
            text-align:  left;
        }
        td{
            color: #000000

        }
        @keyframes zoomInOut {
      0% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.1);
      }
      100% {
        transform: scale(1);
      }
    }
    .errorMsg {
        color: red;
        font-weight: bold;
        font-size: 16px;
        text-align: center;

      animation: zoomInOut 1.5s infinite;
    }
    </style>
    <title>MyEstateShield – USVI Wills & Trusts</title>
</head>
<body>
    {{-- <div class="trust-page print-content"> --}}
        <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('backend/assets/img/Logo.png'))) }}" alt="Logo">
            </div>
            @if (Auth::user()->hasRole('Attorney'))
                @if ($temps->is_attroney_approved == 0 ||$temps->is_attroney_approved == 2 ||$temps->is_approval_send == 2)
                  <a href="{{route('attorney.template.accept',$temps->id)}}"><button class="print-button">Accept</button></a>
                 <a href="{{route('attorney.template.reject',$temps->id)}}"> <button class="reject-button">Reject</button> </a>

                  @elseif($temps->is_attroney_approved == 1 && (($temps->is_client_approved == 0&&$temps->is_approval_send == 0) || ($temps->is_client_approved == 2&&$temps->is_approval_send == 1)))

                   <a href="{{ route('attorney.template.send.approval', ['id' => $temps->id, 'status' => 2]) }}"> <button class="reject-button">Reject</button> </a>
                 <a href="{{ route('attorney.template.send.approval', ['id' => $temps->id, 'status' => 1]) }}"> <button class="print-button">Send For Approval</button></a>

                 @elseif ($temps->is_pdfgenerate == 0 && $temps->is_client_approved==1)
                  <a href="{{route('attorney.template.reject',$temps->id)}}" ><button class="reject-button">Reject</button></a>

                  @elseif ($temps->is_approval_send == 1 && $temps->is_client_approved==0 && $temps->attorney_bypass_approval==0)
                  <span class="errorMsg">The template is pending client approval. Would you like to proceed without obtaining the client's approval?</span>
                  <a href="{{route('attorney.template.bypass',$temps->id)}}" ><button class="reject-button">Continue</button></a>
                @endif
                @elseif (Auth::user()->hasRole('Client'))
                @if ($temps->is_approval_send == 1 && $temps->is_client_approved==0 && $temps->attorney_bypass_approval==0)
                  <a href="{{ route('client.template.approve', ['id' => $temps->id, 'status' => 1]) }}"><button class="print-button">Approve</button></a>
                  {{-- <a href="{{ route('client.template.approve', ['id' => $temps->id, 'status' => 2]) }}"><button class="reject-button">Reject</button></a> --}}
                  <a href="javascript:;" onclick="rejectTemp({{ $temps->id }})"><button class="reject-button">Reject</button></a>
                  @endif

            @endif

        </div>
        {!!$temps->details??'NA'!!}
{{-- </div> --}}
 <!--Accept/reject-->

 <div id="rejectModal" class="modal fade">
    <div class="modal-dialog modal-confirm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Are you sure?</h4>
                <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('client.template.reject') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="assign_to" id="attorney_id">
                <input type="hidden" name="case_id" id="case_id">
                <div class="modal-body">
                    <p id="message">.</p>
                    <div class="row">
                        <h6 class="my-0 text-sm">Reason</h6>
                        <div class="input-group input-group-outline mb-3">
                            <textarea name="client_reason" rows="4" class="form-control" placeholder="Please write rejection reason" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit"  class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<link id="pagestyle" href="{{asset('backend/assets/css/material-dashboard.css?v=3.0.5')}}" rel="stylesheet" />
<script src="{{asset('backend/assets/js/core/bootstrap.min.js')}}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function rejectTemp(id) {
        const attorney_id = {{ $clientcase->attorney_id }}
        const case_id = {{ $clientcase->id }}
        message = 'Do you want to reject this Template? This process cannot be undone.';
        $('#message').html(message);
        $('#edit_id').val(id);
        $('#attorney_id').val(attorney_id);
        $('#case_id').val(case_id);
        $('#rejectModal').modal('show');

}
</script>
 <script>
        function printPage() {
            // Add 'no-print' class to the button
            document.querySelector('button').classList.add('no-print');

            // Call the print method
            window.print();
            // Remove the 'no-print' class after printing is done
            setTimeout(function () {
                document.querySelector('button').classList.remove('no-print');

            }, 1000); // Adjust the delay as needed
        }
    </script>
</body>
</html>
