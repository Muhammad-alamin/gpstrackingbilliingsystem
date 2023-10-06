 <!---========================== javascript ==========================-->
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/jquery-3.6.0.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/bootstrap.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/jquery.fancybox.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/jQuery.style.switcher.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/jquery.flexslider-min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/color-scheme.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/owl.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/swiper.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/isotope.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/countdown.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/simpleParallax.min.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/appear.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/jquery.countTo.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/sharer.js') }}'></script>
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/validation.js') }}'></script>
 <!-- map script -->
 <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA-CE0deH3Jhj6GN4YvdCFZS7DpbXexzGU"></script>
 <script src="{{ asset('assets/new_frontend/assets/js/gmaps.js') }}"></script>
 <script src="{{ asset('assets/new_frontend/assets/js/map-helper.js') }}"></script>
 <!-- main-js -->
 <script type='text/javascript' src='{{ asset('assets/new_frontend/assets/js/creote-extension.js') }}'></script>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!---========================== javascript ==========================-->

<!-- Toaster message -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
{!! Toastr::message() !!}
<script>
    @if($errors->any())
        @foreach($errors->all() as $error)
              toastr.error('{{ $error }}','Error',{
                  closeButton:true,
                  progressBar:true,
               });
        @endforeach
    @endif
</script>

<!-- If you want to use the popup integration, -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
crossorigin="anonymous"></script>
