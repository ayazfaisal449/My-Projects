<!DOCTYPE html>
<html lang="en">
<head>
@include('frontend-web.layouts.includes.header')
<title>MyEstateShield – USVI Wills & Trusts</title>
<style>
    iframe {
        height: 700px !important;
        margin-top: 60px
    }
</style>
</head>
<body data-plugin-scroll-spy data-plugin-options="{'target': '#header'}">
	<div class="body">
 @include('frontend-web.layouts.includes.top-nav')
 <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js"></script>
<script>
 let type = '{{ $type }}'

     Calendly.initInlineWidget({
         url: 'https://calendly.com/stevelowecfp/estateshield-discovery-call-web-inquiry'
     });


</script>
</div>
@include('frontend-web.layouts.includes.footer')
@include('frontend-web.layouts.includes.scripts')
<script>
    // Get references to the button and the div
    const showButton = document.getElementById('showButton');
    const myDiv = document.getElementById('myDiv');

    // Add a click event listener to the button
    showButton.addEventListener('click', function() {
        // Check if the div is currently hidden
        if (myDiv.style.display === 'none') {
            // If it's hidden, show it
            myDiv.style.display = 'block';
        } else {
            // If it's visible, hide it
            myDiv.style.display = 'none';
        }
    });
    const showButtonone = document.getElementById('showButtonone');
    const myDivone = document.getElementById('myDivone');

    // Add a click event listener to the button
    showButtonone.addEventListener('click', function() {
        // Check if the div is currently hidden
        if (myDivone.style.display === 'none') {
            // If it's hidden, show it
            myDivone.style.display = 'block';
        } else {
            // If it's visible, hide it
            myDivone.style.display = 'none';
        }
    });
    // Get all the card elements
    const cards = document.querySelectorAll('.featured-boxes-modern-style-2');

    // Add click event listeners to the cards
    cards.forEach((card, index) => {
        card.addEventListener('click', () => {
            highlightColumn(index);
        });
    });

    // Function to highlight the corresponding column in the pricing table
    function highlightColumn(index) {
        // Get all the columns in the pricing table
        const columns = document.querySelectorAll('.pricing-table .col-md-4');

        // Remove the 'highlight' class from all columns
        columns.forEach(column => {
            column.classList.remove('highlight');
        });

        // Add the 'highlight' class to the corresponding column
        columns[index].classList.add('highlight');
    }
</script>

</body>
</html>
