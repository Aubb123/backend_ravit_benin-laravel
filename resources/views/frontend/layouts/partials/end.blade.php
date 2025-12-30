
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/jquery-3.4.1.min.js') }}"></script>
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/popper-1.16.0.min.js') }}"></script>
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/bootstrap.min.js') }}"></script>
  <script>
    $(window).on('load', function () {
      $("body").addClass("loaded");
    });
  </script>
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/ytdefer.min.js') }}"></script>
  <script src="{{ asset(getEnvFolder() . 'frontend/assets/js/script.js') }}"></script>

  <!-- Pre load script -->
  <script>
    // preloader
    $(window).on('load', function () {
        // Ajouter un délai de 2000 millisecondes (2 secondes) avant de masquer le preloader
        setTimeout(function () {
            $(".preloader").fadeOut("slow");
        }, 1500);
    });
  </script>

</body>


</html>