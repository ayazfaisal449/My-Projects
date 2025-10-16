@extends('frontend-web.layouts.master')
@section('style')
 
        <style>
            /* Add the styles for highlighting cards here */
            .highlight-card {
                /* border: 12px solid #e7a5e2; */
                background: linear-gradient(to bottom left, #d297ce, #d822c9); /* Beautiful purple border with width 12px for cards */
            }
        
            /* Add the styles for highlighting plans here */
            .highlight-plan {
                 /* Orange border with width 2px for plans */
                 background-color: #d297ce;
            }
        </style>
@endsection
@section('content')  
       <div role="main" class="main ">

            <div class="container position-relative " >
                <div class="row jutify-content-center text-center">
                    <div class="col-lg-12 order-lg-1">
                        <div class="blog-posts">

                            <div class="row" style="margin-top: 150px;">
                                <div class="col">
                                    <article class="border-bottom-0">
                                        <span class="thumb-info thumb-info-no-borders custom-thumb-info-style-1 pb-2 mb-2 mb-md-4">
                                            <span class="thumb-info-wrapper">
                                                <img src="{{asset('frontend/img/blog-1.jpg')}}" class="img-fluid" alt="">
                                                <!-- <span class="custom-thumb-info-date text-color-light bg-primary">
                                                    28
                                                    <span>APR</span> -->
                                                </span>
                                            </span>
                                        </span>
                                        <h2 class="font-weight-semibold custom-fs-1 line-height-3 ls-0 mb-3 text-6"><a href="#" class="text-color-dark text-6 text-decoration-none">Start your Will and submit for review</a></h2>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur lectus lacus, rutrum sit amet placerat et, bibendum nec mauris. Duis molestie, purus eget placerat viverra, nisi odio gravida sapien, congue tincidunt nisl ante nec tellus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce sagittis, massa fringilla consequat blandit, mauris ligula porta nisi, non tristique enim sapien vel nisl. Suspendisse vestibulum lobortis dapibus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Praesent nec tempus nibh. Donec mollis commodo metus et fringilla. Etiam venenatis, diam id adipiscing convallis, nisi eros lobortis tellus, feugiat adipiscing ante ante sit amet dolor. Vestibulum vehicula scelerisque facilisis. Sed faucibus placerat bibendum. Maecenas sollicitudin commodo justo, quis hendrerit leo consequat ac. Proin sit amet risus sapien, eget interdum dui. Proin justo sapien, varius sit amet hendrerit id, egestas quis mauris.</p>
                                        <p>Ut ac elit non mi pharetra dictum nec quis nibh. Pellentesque ut fringilla elit. Aliquam non ipsum id leo eleifend sagittis id a lorem. Sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Aliquam massa mauris, viverra et rhoncus a, feugiat ut sem. Quisque ultricies diam tempus quam molestie vitae sodales dolor sagittis. Praesent commodo sodales purus. Maecenas scelerisque ligula vitae leo adipiscing a facilisis nisl ullamcorper. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;</p>
                                        <p>Curabitur non erat quam, id volutpat leo. Nullam pretium gravida urna et interdum. Suspendisse in dui tellus. Cras luctus nisl vel risus adipiscing aliquet. Phasellus convallis lorem dui. Quisque hendrerit, lectus ut accumsan gravida, leo tellus porttitor mi, ac mattis eros nunc vel enim. Nulla facilisi. Nam non nulla sed nibh sodales auctor eget non augue. Pellentesque sollicitudin consectetur mauris, eu mattis mi dictum ac. Etiam et sapien eu nisl dapibus fermentum et nec tortor.</p>
                                        <p>Curabitur nec nulla lectus, non hendrerit lorem. Quisque lorem risus, porttitor eget fringilla non, vehicula sed tortor. Proin enim quam, vulputate at lobortis quis, condimentum at justo. Phasellus nec nisi justo. Ut luctus sagittis nulla at dapibus. Aliquam ullamcorper commodo elit, quis ornare eros consectetur a. Curabitur nulla dui, fermentum sed dapibus at, adipiscing eget nisi. Aenean iaculis vehicula imperdiet. Donec suscipit leo sed metus vestibulum pulvinar. Phasellus bibendum magna nec tellus fringilla faucibus. Phasellus mollis scelerisque volutpat. Ut sed molestie turpis. Phasellus ultrices suscipit tellus, ac vehicula ligula condimentum et.</p>
                                        <p>Aenean metus nibh, molestie at consectetur nec, molestie sed nulla. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam nec euismod urna. Donec gravida pharetra ipsum, non volutpat ipsum sagittis a. Phasellus ut convallis ipsum. Sed nec dui orci, nec hendrerit massa. Curabitur at risus suscipit massa varius accumsan. Proin eu nisi id velit ultrices viverra nec condimentum magna. Ut porta orci quis nulla aliquam at dictum mi viverra. Maecenas ultricies elit in tortor scelerisque facilisis. Mauris vehicula porttitor lacus, vel pretium est semper non. Ut accumsan rhoncus metus non pharetra. Quisque luctus blandit nisi, id tempus tellus pulvinar eu. Nam ornare laoreet mi a molestie. Donec sodales scelerisque congue. </p>
                                                              
                                    </article>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>            
            </div>             
    </div>
@endsection
@section('script')
  <script>
    // Get all the card elements
    const cards = document.querySelectorAll('.featured-boxes-modern-style-2');

    // Get all the columns in the pricing table
    const columns = document.querySelectorAll('.pricing-table .col-md-4');

    // Add click event listeners to the cards
    cards.forEach((card, index) => {
        card.addEventListener('click', () => {
            toggleSelection(index);
            updateHighlight();
        });
    });

    // Function to toggle the selection of a card
    function toggleSelection(index) {
        // Toggle the 'highlight-card' class of the clicked card
        cards[index].classList.toggle('highlight-card');
    }

    // Function to update the highlight of the corresponding column in the pricing table
    function updateHighlight() {
        // Remove the 'highlight-plan' class from all columns
        columns.forEach(column => {
            column.classList.remove('highlight-plan');
        });

        // Find the last selected card
        let lastSelectedIndex = -1;
        cards.forEach((card, index) => {
            if (card.classList.contains('highlight-card')) {
                lastSelectedIndex = index;
            }
        });

        // If a card is selected, highlight the corresponding column in the pricing table
        if (lastSelectedIndex !== -1) {
            columns[lastSelectedIndex].classList.add('highlight-plan');
        }
    }
</script>  
@endsection