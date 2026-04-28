
@extends('dcabasic.dcabasics')
@section('content')
<style>
    /* body{background-color:lightgray;} */
    #mktsection, #newssection, #searc{
      display:none;
    }
</style>
<body>
    <h2 style="text-align:center"></h2>
    {{-- <x-logins /> --}}


                <style>
                    form{
                        width: 100%;
                        margin: auto;
                        margin-top: 1%;

                    }
                    label{ font-size:15pt; font-variant: bold; }
                </style>

                <div class="container-fluid">
<div class="row">
     <div class="col-md-3">
            <button class="text-white bg-dark form-control">Admin Section</button>

            <button class="text-white bg-dark form-control search">Search Records</button>
            <!-- <button class="text-white bg-dark form-control allstudent">All Student</button> -->




        </div>
        <div class="col-md-9">
{{-- Table --}}
          <div class="table-responsive modal-body patientl" style='background-color:gree;margin:auto; width:100%;' id="g1search">
            <div class="modal-body"> <p style="text-align: center;"> <b>Students Subject</b> Info</p>
                    <table style="margin:auto" class="table caption-top stripped" id="">
                        {{-- <caption id="clslistmbal" style='background-color:black; width:15%;text-align:center;color:white;'>Close</caption> --}}
                        <thead>
                          <tr>
                            <th scope="col">Community</th>
                            <th scope="col">Event Date</th>


                            <th scope="col">Full Name</th>
                            <th scope="col">Age</th>
                            <th scope="col">Phone</th>
                           
                            <th scope="col">Daignosis</th>
                            <th scope="col">Treatment Provided</th>
                         
                            <th scope="col" colspan="2">Action</th>


                          </tr>
                        </thead>
                        <tbody id="stafflist4">


                        </tbody>
                      </table>
                </div>
            </div>


       
<form action="/getcashier" id="search" method="post" style='width:50%;'>
              @csrf
              <h3 style='text-align:center;'>Search Record </h3>
                  <div class="row">
                    <div class="col-sm-12">
                     <br> <label for="dateto" class="form-label">Date From</label>
                          <input type="date" id='datefromp' class='form-control'>
                    </div>
                  </div>
                    <div class="row">
                        <div class="col-sm-12">
                          <br> <label for="dateto" class="form-label">Date To</label>
                          <input type="date" id='datetop' class='form-control'>
                          
                          <!-- <select name="session" id="session10" class="form-control">
                         <option value=""></option>

                        <option value="2024/2025">2024/2025</option>
                        <option value="2025/2026">2025/2026</option>
                        <option value="2026/2027">2026/2027</option>


                    </select> -->
                        </div>
                    </div>



              <div class="row">

                <div class="col-sm-12">
                 <br> <button class="form-control primary" id="findrec" style="background-color:black; color:white;">Search</button>
                </div>
              </div>
            </form>

                            </div>
</div>
                </div>
            {{-- </div>

          </div>
        </div> --}}

      </div>
      <script>
       $(document).ready(function(){

$('.search').on('click', function(){
  // alert('hey u');
  $('#search').show();
  $('#patregister').hide();

  // patregister
});
 $('.record').on('click', function(){
  // alert('hey u');
  $('#search').hide();
  $('#patregister').show();

  // patregister
});      

        $(document).on('click', "#ubmit", function(e){

          e.preventDefault();
          alert('welcome to science');
          $.ajax({
          type:"Post",
          url:"/login",
          dataType: "json"
        });
        });




        // Get info from database

        
        $('#findrec').on('click', function(e){
          e.preventDefault();
// datefromp
// datetop
s1= $('#datefromp').val();
s2= $('#datetop').val();

          // alert('hey u');
          $.ajax({
            type:'get',
            url:'getomiwavolunteer',
            data: {'a1':s1, 'a2':s2},
            success:function(response){
              // console.log(response.s);

  // $('#search').hide();
  $('#patregister').hide();
  $('.patientl').show();
               $('#stafflist4').html('');
    $.each(response.s, function(key, item){
    // $.each(response.s1, function(key, item){
 $('#stafflist4').html('');
      $('#stafflist4').append(

                "<tr><td>" +item.community+
                  "</td><td>"+item.date+"</td><td>"
                                      +item.fullname+"</td><td>"
                                      +item.age+"</td><td>"

                                        +item.phone+"</td><td>"

                                                                      +item.diagnosis+"</td><td>"
                                                                        // +item.treatment+"</td><td>"
                                                            +item.treatment+"</td><td><button class='btn btn-primary edith1' value="+item.id+">Edit</button></td><td><button class='btn btn-danger edith1' value="+item.id+">Deleter</button></td></td></tr>"
                                                                       
                                                          );


                                                          $('#stafflist').html('');                                                                                                });
            }


          })

        });
      });
      </script>
      @endsection

