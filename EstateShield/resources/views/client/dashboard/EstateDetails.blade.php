@extends('client.layouts.master')
@section('style')
<style>
    .choices__inner {
        border: 1px solid #d2d6da;
    }

    .choices__input {
        background-image: none !important;
    }

    .nav-link {
        color: inherit;
    }

    .nav-tabs .nav-link.active {
        border-bottom: 4px solid #26B86E;
        background: inherit;
    }

    .nav-tabs .nav-link {
        border: none;
    }


    /*  */
    [data-steps] {
        display: flex;
        counter-reset: step;
        margin: 50px 0px;

    }

    .list {
        display: flex;
        justify-content: center;
        align-items: center;
        list-style: none;
        width: 33.33%;
        text-align: center;
        position: relative;
    }

    .list::before {
        content: counter(step);
        counter-increment: step;
        position: absolute;
        display: block;
        width: 30px;
        height: 30px;
        background-color: #ff0000;
        color: #ffffff;
        border-radius: 5px;
        line-height: 30px;
        top: -35px;
    }

    .list:not(:first-child)::after {
        content: " ";
        width: 100%;
        height: 2px;
        background-color: #000000;
        position: absolute;
        z-index: -1;
        left: -50%;
        top: -21px;
    }

    .list.active::before,
    .list:not(:first-child).active::after {
        background-color: #27AE60;
    }

    .btn-container {
        display: flex;
        justify-content: space-between;
        width: 50%;
    }

    .btn {
        border-radius: 4px;
        /* background-color: #0000ff; */
        padding: 0.5em;
        outline: none;
        /* color: #ffffff; */
        cursor: pointer;
    }

    .btn.disabled {
        background-color: #333;
        cursor: no-drop;
    }

    .single-form {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-around;
        position: relative;
        border: 1px solid;
        border-radius: 4px;
        width: 80%;
        min-height: 400px;
        margin: 0 auto;
    }

    .single-form.hide {
        display: none;
    }

    .input-field {
        width: 50%;
        padding: 1em;
        position: relative;
        outline: none;
    }

    .btn {
        border-radius: 4px;
        /* background-color: #0000ff; */
        padding: 0.5em;
        outline: none;
        color: #;
        cursor: pointer;
    }

    .input-field.invalid {
        border: 1px solid #FF0000;
    }

    #formData {
        width: 400px;
        white-space: break-spaces;
    }

    .card0 {
        background-color: #F5F5F5;
        border-radius: 8px;
        z-index: 0
    }

    .card00 {
        z-index: 0
    }

    .card1 {
        margin-left: 40px;
        z-index: 0;
        border-right: 1px solid #F5F5F5
    }

    .card2 {
        display: none
    }

    .card2.show {
        display: block
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
        background-color: #E53935
    }

    .next-button {
        width: 18%;
        height: 50px;
        background-color: #BDBDBD;
        color: #fff;
        border-radius: 6px;
        padding: 10px;
        cursor: pointer
    }

    .next-button:hover {
        background-color: #E53935;
        color: #fff
    }

    .get-bonus {
        margin-left: 154px
    }



    #progressbar {
        position: absolute;
        left: -9px;
        overflow: hidden;
        color: #E53935
    }

    #progressbar li {
        list-style-type: none;
        font-size: 8px;
        font-weight: 400;
        margin-bottom: 36px
    }

    #progressbar li:nth-child(3) {
        margin-bottom: 88px
    }

    #progressbar .step0:before {
        content: "";
        color: #fff
    }

    #progressbar li:before {
        width: 30px;
        height: 30px;
        line-height: 30px;
        display: block;
        font-size: 20px;
        background: #fff;
        border: 2px solid #E53935;
        border-radius: 50%;
        margin: auto
    }

    #progressbar li:last-child:before {
        width: 40px;
        height: 40px
    }

    #progressbar li:after {
        content: '';
        width: 3px;
        height: 66px;
        background: #BDBDBD;
        position: absolute;
        left: 58px;
        top: 15px;
        z-index: -1
    }

    #progressbar li:last-child:after {
        top: 147px;
        height: 132px
    }

    #progressbar li:nth-child(3):after {
        top: 81px
    }

    #progressbar li:nth-child(2):after {
        top: 0px
    }

    #progressbar li:first-child:after {
        position: absolute;
        top: -81px
    }

    #progressbar li.active:after {
        background: #E53935
    }

    #progressbar li.active:before {
        background: #E53935;
        font-family: FontAwesome;
        content: "\f00c"
    }

    .tick {
        width: 100px;
        height: 100px
    }

    .prev {
        display: block;
        position: absolute;
        left: 40px;
        top: 20px;
        cursor: pointer
    }

    .prev:hover {
        color: #D50000 !important
    }

    @media screen and (max-width: 912px) {
        .card00 {
            padding-top: 30px
        }

        .card1 {
            border: none;
            margin-left: 50px
        }

        .card2 {
            border-bottom: 1px solid #F5F5F5;
            margin-bottom: 25px
        }

        .social {
            height: 30px;
            width: 30px;
            font-size: 15px;
            padding-top: 8px;
            margin-top: 7px
        }

        .get-bonus {
            margin-top: 40px !important;
            margin-left: 75px
        }

        #progressbar {
            left: -9px
        }
    }

    .main {
        max-width: 200px;
        width: 200px;
    }

    .has-search .form-control {
        padding-left: 2.375rem;
    }

    .has-search .form-control-feedback {
        position: absolute;
        z-index: 2;
        display: block;
        /* width: 2.375rem; */
        padding-left: 15px;
        height: 2.375rem;
        line-height: 2.375rem;
        text-align: center;
        pointer-events: none;
        color: #aaa;

    }

    .search:focus {
        display: block;
        border-bottom: 1px solid #aaa;
        border-radius: 2px;
    }

    .tabbable-panel {
        border: 1px solid #eee;
        padding: 10px;
    }

    .tabbable-line>.nav-tabs {
        border: none;
        margin: 0px;
    }

    .tabbable-line>.nav-tabs>li {
        margin: 10px;
    }

    .tabbable-line>.nav-tabs>li>a {
        border: 0;
        margin-right: 0;
        color: #737373;
    }

    .tabbable-line>.nav-tabs>li>a>i {
        color: #a6a6a6;
    }

    /* .tabbable-line > .nav-tabs > li.open, .tabbable-line > .nav-tabs > li:hover {
        border-bottom: 4px solid rgb(80,144,247);
      } */
    .tabbable-line>.nav-tabs>li.open>a,
    .tabbable-line>.nav-tabs>li:hover>a {
        border: 0;
        background: none !important;
        color: #333333;
    }

    .tabbable-line>.nav-tabs>li.open>a>i,
    .tabbable-line>.nav-tabs>li:hover>a>i {
        color: #a6a6a6;
    }

    .tabbable-line>.nav-tabs>li.open .dropdown-menu,
    .tabbable-line>.nav-tabs>li:hover .dropdown-menu {
        margin-top: 0px;
    }

    .tabbable-line>.nav-tabs>li.active {
        border-bottom: 4px solid #26B86E;
        position: relative;
    }

    .tabbable-line>.nav-tabs>li.active>a {
        border: 0;
        color: #333333;
    }

    .tabbable-line>.nav-tabs>li.active>a>i {
        color: #404040;
    }

    .tabbable-line>.tab-content {
        margin-top: -3px;
        background-color: #fff;
        border: 0;
        border-top: 1px solid #eee;
        /* padding: 15px 0; */
    }

    .portlet .tabbable-line>.tab-content {
        padding-bottom: 0;
    }

    .card {
        box-shadow: 0 4px 25px 1px rgb(0 0 0 / 5%), 0 1px 2px 1px rgb(0 0 0 / 6%);
    }


    button.accordion {
        width: 100%;
        background-color: whitesmoke;
        border: none;
        outline: none;
        text-align: left;
        padding: 15px 20px;
        font-size: 18px;
        color: #333;
        cursor: pointer;
        transition: background-color 0.2s linear;
    }

    button.accordion:after {
        font-family: FontAwesome;
        content: "\f150";
        font-family: "fontawesome";
        font-size: 18px;
        float: right;
    }

    button.accordion.is-open:after {
        content: "\f151";
    }

    button.accordion:hover,
    button.accordion.is-open {
        background-color: #ddd;
    }

    .accordion-content {
        background-color: white;
        border-left: 1px solid whitesmoke;
        border-right: 1px solid whitesmoke;
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.2s ease-in-out;
    }
</style>
@endsection
@section('content')

<div class="container-fluid py-2" style="overflow: hidden;">
    <div class="">
        <div class="">
            <div class="col-lg-5 mb-0">
                <p class="mb-0 px-1 font-weight-bold">Estate Detail</p>
                <div class="d-flex">
                    <ul class="d-flex justify-content-between px-3">
                        <li class="mx-1 text-xs">Cases</li>
                        <li class=" mx-4 text-xs">Action Item</li>
                        <li class=" mx-2 text-xs">Estate Summary</li>
                    </ul>
                
                </div>
            </div>
          <div class="col-lg-12">
            <div class="card">
                <div class="card m-3">
                    <small class="px-3 pt-3   ">Total Estate Value</small>
                    <div class="col-lg-12 d-flex justify-content-between">
                        <div class="col-lg-6 px-4 pt-4">
                            <h3 style="color:#00DD97">$894,400</h3>
                            <div class="d-flex">
                                <small class="font-weight-bold text-dark">Current Estate Value</small>
                                <small class="font-weight-bold text-dark mx-3">$994,401</small>
                            </div>
                            <div class="d-flex mt-2">
                                <small class="font-weight-bold text-dark">Payable on Death</small>
                                <small class="font-weight-bold text-dark mx-3">$5000,000</small>
                            </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="card-body d-flex p-3 pt-0">
                          <div class="chart w-50">
                          <canvas id="pie-chart" class="chart-canvas" height="150"></canvas>
                         </div>
                          <div class="w-50 my-auto ms-5">
                          <span class="badge badge-lg badge-dot me-4 d-block text-start">
                  <i class="" style="background-color:#00659B"></i>
                  <span class="text-dark">Real Estate</span>
                                 </span>
                <span class="badge badge-lg badge-dot me-4 d-block text-start">
                  <i class="" style="background-color:#14A0C0"></i>
                  <span class="text-dark">Financial Accounts</span>
                </span>
                <span class="badge badge-lg badge-dot me-4 d-block text-start">
                  <i class="" style="background-color:#01DE98"></i>
                  <span class="text-dark">Life Insurance</span>
                </span>
                <span class="badge badge-lg badge-dot me-4 d-block text-start">
                  <i class="" style="background-color:#4EE9F5"></i>
                  <span class="text-dark">Business Interest</span>
                </span>
                <span class="badge badge-lg badge-dot me-4 d-block text-start" >
                  <i class="" style="background-color:#FFB456"></i>
                  <span class="text-dark">Other</span>
                </span>
                 </div>
            </div>
                        </div>
                    </div>

</div>
<div class="d-flex justify-content-between m-3 ">
    <div>Assets</div>
    <div> 
        <button class="btn  ms-auto mb-0 text-light" type="button" title="Send"  data-bs-toggle="modal"  data-bs-target="#exampleModal"  style="background-color: #26B86E;text-transform: none;">Add Asset</button></div>
                </div>
                <div class="table-responsive">
                <table class="table align-items-center mb-0">
                  <thead style="background-color: #F4F6F8;border-radius: 10px !important;">
                    <tr>
                      <th class="text-xs font-weight-bolder " style="text-transform: none;">Asset</th>
                      <th class="px-2  text-xs font-weight-bolder " style="text-transform: none;">Type   </th>
                      <th class="text-xs px-2  font-weight-bolder " style="text-transform: none;">Belongs To</th>
                      <th class="text-xs px-2  font-weight-bolder " style="text-transform: none;">Asset Value</th>
                      
                      <th class="text-center text-xs font-weight-bolder " style="text-transform: none;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div>
                          <div class="d-flex px-3 mb-0  ">
                            <div class="form-check my-auto">
                              <input class="form-check-input" type="checkbox" id="customCheck1">
                            </div>
                            <span class="material-symbols-outlined  text-info mt-2">tour</span>
                              <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">1234 Street<br/>Lorem ipsum</p>
                            
                          </div>
                        </div>
                      </td>
                      <td class=" text-dark">
                        <button class="badge border-none badge-info  px-3 py-2" style="border:none">Real Estate</button>
                      </td>
                      <td class="text-xs text-dark">Pare</td>
                      <td class="text-xs text-dark">$100,000
                        <br/>3 months ago
                      </td>
                       
                      <td class="align-middle text-center">
                   
                         <p class="text-xs font-weight-normal mb-0">
                        <div class="dropstart">
                          <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="material-icons text-xl">more_vert</i>
                          </a>
                          <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                            aria-labelledby="dropdownMarketingCard">
                            <li class="d-flex">
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    Edit
                                  </h6>
                                </div>
                              </div>
                            </li>
                            <li>
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto">
                                    View
                                  </h6>
                                </div>
                              </div>
                            </li>
                            <li>
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto">
                                    Delete
                                  </h6>
                                </div>
                              </div>
                            </li>
                          </ul>
                        </div>
                        </p> 
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div>
                          <div class="d-flex px-3 mb-0  ">
                            <div class="form-check my-auto">
                              <input class="form-check-input" type="checkbox" id="customCheck1">
                            </div>
                            <span class="material-symbols-outlined  text-success mt-2">donut_small</span>
                    
                              <p class="mb-0 py-1 mx-2 font-weight-normal text-xs text-dark">1234 Street<br/>Lorem ipsum</p>
                            
                          </div>
                        </div>
                      </td>
                      <td class=" text-dark">
                        <button class="badge border-none badge-success  px-3 py-2" style="border:none">Life Insurance</button>
                      </td>
                      <td class="text-xs text-dark">Pare</td>
                      <td class="text-xs text-dark">$100,000
                        <br/>3 months ago
                      </td>
                       
                      <td class="align-middle text-center">
                   
                         <p class="text-xs font-weight-normal mb-0">
                        <div class="dropstart">
                          <a href="javascript:;" class="text-secondary" id="dropdownMarketingCard"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="material-icons text-xl">more_vert</i>
                          </a>
                          <ul class="dropdown-menu dropdown-menu-lg-start px-2 py-3"
                            aria-labelledby="dropdownMarketingCard">
                            <li class="d-flex">
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    Edit
                                  </h6>
                                </div>
                              </div>
                            </li>
                            <li>
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto">
                                    View
                                  </h6>
                                </div>
                              </div>
                            </li>
                            <li>
                              <div class="d-flex align-items-center py-1">
                                <div class="ms-2">
                                  <h6 class="text-xs font-weight-normal my-auto">
                                    Delete
                                  </h6>
                                </div>
                              </div>
                            </li>
                          </ul>
                        </div>
                        </p> 
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
                 </div>

          </div>
  
</div>
</div>

<!-- modal add assets -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add New Asset</h5>
            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="" method="POST" >
                @csrf
                <div class="row mb-2">
                    <h6 class="my-0 text-sm">Add New Asset<sup class="text-danger ">*</sup></h6>
                    <div class="input-group input-group-outline">
                        <input type="text" class="form-control" name="fname" required autocomplete="off" >
                    </div>
              </div>
              <div class="row mb-2">
                <h6 class="my-0 text-sm">Type<sup class="text-danger ">*</sup></h6>
                <div for="field" class="input-group input-group-outline  ">
                      <select class="form-control" name="websites[]" for="field" id="field" id="Property"  >
                        <option value="Select Client">Select Type</option>
                             <option value="Select Client">Asset type 1</option>
                             <option value="Select Client">Asset type 2</option>
                             <option value="Select Client">Asset type 3</option>
                             <option value="Select Client">Asset type 4</option>
                             <option value="Select Client">Asset type 5</option>
                       </select>

               </div>
          </div>
          <div class="row mb-2">
            <h6 class="my-0 text-sm">Belongs To<sup class="text-danger ">*</sup></h6>
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" name="contact" required autocomplete="off" >
            </div>
      </div>
      <div class="row mb-2">
        <h6 class="my-0 text-sm">Asset value<sup class="text-danger ">*</sup></h6>
        <div class="input-group input-group-outline">
            <input type="email" class="form-control" name="email" required autocomplete="off" >
        </div>
  </div>
            <div class="modal-footer ">
            <button class="btn  ms-auto mb-0 text-light btn-lg" type="button" title="Send"    style="background-color: #26B86E;text-transform: none;">Add </button></div>
              
            </div>
       </form>
    </div>
   </div>
   </div>
  </div>

@endsection
@section('script')
<script src="../../assets/js/plugins/chartjs.min.js"></script>
<script>
var ctx4 = document.getElementById("pie-chart").getContext("2d");

new Chart(ctx4, {
  type: "pie",
  data: {
    labels: ['Real Estate', 'Financial Accounts', 'Life Insurance', 'Business Interest','Other'],
    datasets: [{
      label: "Projects",
      weight: 9,
      cutout: 0,
      tension: 0.9,
      pointRadius: 2,
      borderWidth: 2,
      backgroundColor: ['#00659B', '#14A0C0', '#01DE98', '#4EE9F5','#FFB456'],
      data: [25, 20, 20,20, 20],
      fill: false
    }],
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false,
      }
    },
    interaction: {
      intersect: false,
      mode: 'index',
    },
    scales: {
      y: {
        grid: {
          drawBorder: false,
          display: false,
          drawOnChartArea: false,
          drawTicks: false,
        },
        ticks: {
          display: false
        }
      },
      x: {
        grid: {
          drawBorder: false,
          display: false,
          drawOnChartArea: false,
          drawTicks: false,
        },
        ticks: {
          display: false,
        }
      },
    },
  },
});
</script>
@endsection