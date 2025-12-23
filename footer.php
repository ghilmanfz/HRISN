 <div class="container-fluid bg-dark text-white-50 footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
     <div class="container py-5">
         <div class="row g-5">
             <div class="col-lg-12 col-md-6">
                 <h1 class="fw-bold text-primary mb-4"><span class="text-white">Sistem Kepegawaian Yayasan Cinta
                         Dhuafa</span>
                 </h1>
             </div>
         </div>
     </div>
 </div>
 <!-- Footer End -->


 <!-- Back to Top -->
 <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


 <!-- JavaScript Libraries -->
 <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
 <script src="assets_home/home/lib/wow/wow.min.js"></script>
 <script src="assets_home/home/lib/easing/easing.min.js"></script>
 <script src="assets_home/home/lib/waypoints/waypoints.min.js"></script>
 <script src="assets_home/home/lib/owlcarousel/owl.carousel.min.js"></script>
 <script src="assets_home/home/lib/parallax/parallax.min.js"></script>
 <script>
     function ambillokasi() {
         var pos = {
             lat: default_lat,
             lng: default_lng
         };

         if (navigator.geolocation) {
             navigator.geolocation.getCurrentPosition(function(position) {
                 pos = {
                     lat: position.coords.latitude,
                     lng: position.coords.longitude
                 };

                 // Send the coordinates to the server using AJAX
                 $.ajax({
                     url: 'store_location.php',
                     type: 'POST',
                     data: {
                         latitude: pos.lat,
                         longitude: pos.lng
                     },
                     success: function(response) {
                         console.log(response);
                     },
                     error: function(error) {
                         console.log(error);
                     }
                 });

             }, function() {
                 handleNoGeolocation(true);
             });
         } else {
             handleNoGeolocation(false);
         }

         console.log(pos);
         return pos;
     }
     ambillokasi();
 </script>
 <!-- Template Javascript -->
 <script src="assets_home/home/js/main.js"></script>

 </body>

 </html>