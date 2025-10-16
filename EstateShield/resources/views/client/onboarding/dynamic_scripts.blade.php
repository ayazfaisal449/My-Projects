 <!--   Core JS Files   -->
 <script src="{{ asset('/backend/assets/js/core/popper.min.js') }}"></script>
 <script src="{{ asset('/backend/assets/js/core/bootstrap.min.js') }}"></script>
 {{-- <script src="{{ asset('/backend/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
 <script src="{{ asset('/backend/assets/js/plugins/smooth-scrollbar.min.js') }}"></script> --}}
 <!-- Kanban scripts -->
 <script src="{{ asset('/backend/assets/js/plugins/dragula/dragula.min.js') }}"></script>
 <script src="{{ asset('/backend/assets/js/plugins/jkanban/jkanban.js') }}"></script>
 <script src="{{ asset('/backend/assets/js/plugins/multistep-form.js') }}"></script>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 <script src="{{asset('js/onboarding-validation.js')}}"></script>
 <script>
     //table 1 function
     function tb1_col1(val) {
         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {

             if ($(this).val() != "" && $(this).val() != null) {

                 total += parseFloat($(this).val());
                 count += 1;


             }

         })
         if (count > 0) {
             var average = total / count;

             if (data == "tb1_col1") {
                 //  $('#tb1_col1_avg').text(average.toFixed(4));
                 $('#tb1_col1_avg').val(average.toFixed(2));
             } else if (data == "tb1_col2") {
                 $('#tb1_col2_avg').val(average.toFixed(2));
             } else if (data == "tb1_col3") {
                 $('#tb1_col3_avg').val(average.toFixed(4));
             } else if (data == "tb1_col4") {
                 $('#tb1_col4_avg').val(average.toFixed(4));
             }
         }
         //Calcualte Rank of tb 1
         var averageScores = [
             parseFloat($('#tb1_col1_avg').val()),
             parseFloat($('#tb1_col2_avg').val()),
             parseFloat($('#tb1_col3_avg').val()),
             parseFloat($('#tb1_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb1_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });
     }

     //table 2 function
     function tb2_col(val) {
         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             //   alert($(this).val());
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb2_col1") {
                 $('#tb2_col1_avg').val(average.toFixed(2));
             } else if (data == "tb2_col2") {
                 $('#tb2_col2_avg').val(average.toFixed(2));
             } else if (data == "tb2_col3") {
                 $('#tb2_col3_avg').val(average.toFixed(2));
             } else if (data == "tb2_col4") {
                 $('#tb2_col4_avg').val(average.toFixed(2));
             }
         }

         //Calcualte Rank of tb 2
         var averageScores = [
             parseFloat($('#tb2_col1_avg').val()),
             parseFloat($('#tb2_col2_avg').val()),
             parseFloat($('#tb2_col3_avg').val()),
             parseFloat($('#tb2_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb2_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });
     }

        //table 8 execture 2 function
        function tb8_col(val) {
         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             //   alert($(this).val());
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb8_col1") {
                 $('#tb8_col1_avg').val(average.toFixed(2));
             } else if (data == "tb8_col2") {
                 $('#tb8_col2_avg').val(average.toFixed(2));
             } else if (data == "tb8_col3") {
                 $('#tb8_col3_avg').val(average.toFixed(2));
             } else if (data == "tb8_col4") {
                 $('#tb8_col4_avg').val(average.toFixed(2));
             }
         }

         //Calcualte Rank of tb 2
         var averageScores = [
             parseFloat($('#tb8_col1_avg').val()),
             parseFloat($('#tb8_col2_avg').val()),
             parseFloat($('#tb8_col3_avg').val()),
             parseFloat($('#tb8_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb8_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });
     }
     //table 3 function
     function tb3_col(val) {
         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             //   alert($(this).val());
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb3_col1") {
                 $('#tb3_col1_avg').val(average.toFixed(2));
             } else if (data == "tb3_col2") {
                 $('#tb3_col2_avg').val(average.toFixed(2));
             } else if (data == "tb3_col3") {
                 $('#tb3_col3_avg').val(average.toFixed(2));
             } else if (data == "tb3_col4") {
                 $('#tb3_col4_avg').val(average.toFixed(2));
             }
         }

         //Calcualte Rank of tb 3
         var averageScores = [
             parseFloat($('#tb3_col1_avg').val()),
             parseFloat($('#tb3_col2_avg').val()),
             parseFloat($('#tb3_col3_avg').val()),
             parseFloat($('#tb3_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb3_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });

     }
     //table 4 function
     function tb4_col(val) {

         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb4_col1") {
                 $('#tb4_col1_avg').val(average.toFixed(2));
             } else if (data == "tb4_col2") {
                 $('#tb4_col2_avg').val(average.toFixed(2));
             } else if (data == "tb4_col3") {
                 $('#tb4_col3_avg').val(average.toFixed(2));
             } else if (data == "tb4_col4") {
                 $('#tb4_col4_avg').val(average.toFixed(2));
             }
         }

         //Calcualte Rank of tb 4
         var averageScores = [
             parseFloat($('#tb4_col1_avg').val()),
             parseFloat($('#tb4_col2_avg').val()),
             parseFloat($('#tb4_col3_avg').val()),
             parseFloat($('#tb4_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb4_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });
     }
     //table 5 function
     function tb5_col(val) {

         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb5_col1") {
                 $('#tb5_col1_avg').val(average.toFixed(2));
             } else if (data == "tb5_col2") {
                 $('#tb5_col2_avg').val(average.toFixed(2));
             } else if (data == "tb5_col3") {
                 $('#tb5_col3_avg').val(average.toFixed(2));
             } else if (data == "tb5_col4") {
                 $('#tb5_col4_avg').val(average.toFixed(2));
             }
         }


         //Calcualte Rank of tb 5
         var averageScores = [
             parseFloat($('#tb5_col1_avg').val()),
             parseFloat($('#tb5_col2_avg').val()),
             parseFloat($('#tb5_col3_avg').val()),
             parseFloat($('#tb5_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb5_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });

     }

     //table 6 function
     function tb6_col(val) {

         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb6_col1") {
                 $('#tb6_col1_avg').val(average.toFixed(2));
             } else if (data == "tb6_col2") {
                 $('#tb6_col2_avg').val(average.toFixed(2));
             } else if (data == "tb6_col3") {
                 $('#tb6_col3_avg').val(average.toFixed(2));
             } else if (data == "tb6_col4") {
                 $('#tb6_col4_avg').val(average.toFixed(2));
             }
         }


         //Calcualte Rank of tb 6
         var averageScores = [
             parseFloat($('#tb6_col1_avg').val()),
             parseFloat($('#tb6_col2_avg').val()),
             parseFloat($('#tb6_col3_avg').val()),
             parseFloat($('#tb6_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb6_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });

     }

     //table 7 function
     function tb7_col(val) {

         var total = 0;
         var count = 0;
         var data = $(val).attr('data-type');
         $('.' + data).each(function() {
             if ($(this).val() != "") {

                 total += parseFloat($(this).val());
                 count += 1;

             }

         })
         if (count > 0) {
             var average = total / count;
             if (data == "tb7_col1") {
                 $('#tb7_col1_avg').val(average.toFixed(2));
             } else if (data == "tb7_col2") {
                 $('#tb7_col2_avg').val(average.toFixed(2));
             } else if (data == "tb7_col3") {
                 $('#tb7_col3_avg').val(average.toFixed(2));
             } else if (data == "tb7_col4") {
                 $('#tb7_col4_avg').val(average.toFixed(2));
             }
         }

         //Calcualte Rank of tb 7
         var averageScores = [
             parseFloat($('#tb7_col1_avg').val()),
             parseFloat($('#tb7_col2_avg').val()),
             parseFloat($('#tb7_col3_avg').val()),
             parseFloat($('#tb7_col4_avg').val())
         ];

         // Sort the average scores in descending order and store their indexes
         var sortedIndices = averageScores.map(function(_, index) {
             return index;
         }).sort(function(a, b) {
             return averageScores[b] - averageScores[a];
         });

         // Assign ranks to candidates based on the sorted scores
         $('.tb7_rank').each(function(index) {
             var average = parseFloat($(this).parent().prev().find('input')
         .val()); // Get the average from the input in the previous column
             var rank = sortedIndices.indexOf(index) + 1;
             $(this).val(rank); // Set the rank as the value of the input field
         });
     }
 </script>

 <script>
     var win = navigator.platform.indexOf('Win') > -1;
     if (win && document.querySelector('#sidenav-scrollbar')) {
         var options = {
             damping: '0.5'
         }
         Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
     }
 </script>

 
 <!-- Github buttons -->
 <script async defer src="https://buttons.github.io/buttons.js"></script>
 <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
 <script src="{{ asset('/backend/assets/js/material-dashboard.min.js?v=3.0.5') }}"></script>
 </body>

 </html>
