
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dominion City Academy</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <script src="{{ asset('jq/jquery.js') }}"></script> 
   <meta name="csrf-token" content="{{ csrf_token() }}">

   <script src="{{ asset('js/bootstrap.min.js') }}"></script>
   <style>


   </style>
</head>
<body class="bg-">
      <nav class="navbar navbar-expand-lg navbar-dark  fixed"  style='background-color: #4A0000;'>
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Dominion City Academy</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDarkDropdown" aria-controls="navbarNavDarkDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavDarkDropdown">
            <ul class="navbar-nav ms-auto">
              {{-- <li class="nav-item dropdown">
                <a class="nav-link" href="/acctexpenses" wire:navigate id="" role="button" data-bs-toggle="" aria-expanded="false">
CAT          </a>
                
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link" wire:navigate href="/acctreciept" id="" role="button" data-bs-toggle="" aria-expanded="false">
                Exam
                </a>
                
              </li>  --}}
            
              {{-- <li class="nav-item dropdown">
                <a class="nav-link" wire:navigate href="/mktprogramme" id="" role="button" data-bs-toggle="" aria-expanded="false">
                 Programme
                </a>
               
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link" wire:navigate href="/mktinvoice" id="" role="button" data-bs-toggle="" aria-expanded="false">
                 Invoice
                </a>
               
              </li> --}}
              {{-- <li class="nav-item dropdown">
                <a class="nav-link" wire:navigate href="/mktadvert" id="" role="button" data-bs-toggle="" aria-expanded="false">
                 Advert
                </a>
               
              </li> --}}
           
      
              <li class="nav-item ">
                <a class="nav-link " href="/omiwa" id="" role="button"  aria-expanded="false">
                Log Out
                </a>
                
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <h2 style="text-align: center;background-color:lightgrey">Class Teacher Section </h2>
    @yield('content')




    </body>

     
      </body>
      <script>
         $(document).ready(function(){

        



        
         });
      </script>



























































































































































