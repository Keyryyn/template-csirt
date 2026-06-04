<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @foreach ($properties->take(1) as $property)
      <link rel="icon" href="{{ asset('storage/' . $property->image) }}">
    @endforeach   

    

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Core CSS -->
    <link rel="stylesheet" href="/css/style.css">
    <style> 
      .hero {
        @foreach ($propertiez->take(1) as $property)
          background-image: url('{{ asset('storage/' . $property->image) }}');
        @endforeach
      }
      .pdfobject-container { 
        height: 100vh;
        border: 1rem solid rgba(0,0,0,.1);
      }
    </style>
    @foreach ($profils->take(1) as $profil)
      <title>{{ $profil->name }}</title>
    @endforeach
    

  </head>
  <body>
      @include('layouts.navbar')
      
      @includeWhen($includeHero, 'layouts.hero')

      <div class="m-0 p-0">
          @yield('container')
      </div>

      @include('layouts.footer')



    
    <!-- Bootstrap Bundle with Popper -->
    <script nonce="{{ csp_nonce() }}" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    
    <script nonce="{{ csp_nonce() }}" type="text/javascript">
      var nav=document.querySelector('nav');

      window.addEventListener('scroll', function(){
          if(window.pageYOffset > 30){
              nav.classList.add('bg-dark', 'shadow', 'navbar-dark');
          } else {
              nav.classList.remove('bg-dark', 'shadow', 'navbar-dark')
          }
      })

      const reloadButton = document.getElementById('reload');
      if (reloadButton) {
        reloadButton.addEventListener('click', function () {
          fetch('/login/reload-captcha')
            .then(function (response) {
              return response.json();
            })
            .then(function (data) {
              const captcha = document.querySelector('.captcha span');
              if (captcha) {
                captcha.innerHTML = data.captcha;
              }
            });
        });
      }

    </script>
  </body>
</html>
