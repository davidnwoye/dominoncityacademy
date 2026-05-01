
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
            <button class="text-white bg-dark form-control">Admin Section </button>

            <button class="text-white bg-dark form-control number"> Records</button>
            <button class="text-white bg-dark form-control search">Search Records</button>

            <!-- <button class="text-white bg-dark form-control allstudent">All Student</button> -->




        </div>
        <div class="col-md-9">
                         {{-- Delete Drug Modal --}}
<div class="modal fade" id="deletemodaldrug" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Record</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateinfo">
            @csrf
            <div class="mb-3">
              {{-- <label for="recipient-name" class="col-form-label">ID:</label> --}}
              <input type="text" hidden class="form-control" id="id4">
            </div>
            <div class="mb-3">
              <label for="recipient-name" class="col-form-label">Are you sure you want to delete?</label>
              {{-- <input type="date" class="form-control" name="date" id="dateu"> --}}
            </div>
            {{-- <div class="mb-3">
              <label for="recipient-name" class="col-form-label">PV Number:</label>
              <input type="text" class="form-control" name="expenses" id="expensesu">
            </div>
              --}}
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn btn-primary " id="deletebutton1">Yes</button>
        </div>
      </div>
    </div>
    </div>
      
{{-- Table --}}
          <div class="table-responsive modal-body patientl" style='background-color:gree;margin:auto; width:100%;' id="g1search">
            <div class="modal-body"> <p style="text-align: center;"> <b>Students Subject</b> Info</p>
                    <table style="margin:auto" class="table caption-top stripped" id="">
                        {{-- <caption id="clslistmbal" style='background-color:black; width:15%;text-align:center;color:white;'>Close</caption> --}}
                        <thead>
                          <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Surname</th>


                            <th scope="col">Other Name</th>
                            <th scope="col">Address</th>
                            <th scope="col">Reason</th>
                           
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Occupation</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Marital Status</th>
                            <th scope="col">DOB</th>
                            <th scope="col">Born Again</th>
                            <th scope="col">When</th>
                            <th scope="col">Baptism</th>
                            <th scope="col">Class Type</th>
                            <th scope="col">Next of kin</th>
                            <th scope="col">Department</th>
                      


                         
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
            url:'getdcastudent',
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

                "<tr><td>" +item.date+
                  "</td><td>"+item.surname+"</td><td>"
                                      +item.othername+"</td><td>"
                                      +item.address+"</td><td>"
                                       +item.reason+"</td><td>"
                                      +item.email+"</td><td>"
                                       +item.phone+"</td><td>"
                                       +item.occupation+"</td><td>"
                                      +item.gender+"</td><td>"
                                       +item.marital+"</td><td>"
                                       +item.dob+"</td><td>"
                                      +item.bornAgain+"</td><td>"
                                       +item.when+"</td><td>"
                                       +item.baptism+"</td><td>"
                                      +item.classType+"</td><td>"
                                       +item.nextOfKin+"</td><td>"
                                    
                                                            +item.department+"</td><td><button class='btn btn-primary edith1' value="+item.id+">Edit</button></td><td><button class='btn btn-danger delete1' value="+item.id+">Delete</button></td></td></tr>"
                                                                       
                                                          );


                                                          $('#stafflist').html('');                                                                                                });
            }


          })

        });
        function rea(){
          $.ajax({

          
            type:'get',
            url:'getdcanumber',
            success:function (response){
              // console.log(response.s);
          $('.number').html( response.s+' Students registered');

            }
        


          });
        }
        rea();
        setInterval(rea, 5000);
         $(document).on('click', '.delete1', function(e){
            e.preventDefault();
let c= $(this).val();
// alert(c);
$tr= $(this).closest('tr');

let data= $tr.children('td').map(function(){

return $(this).text();
}).get();
console.log(data);
$('#deletemodaldrug').modal('show');
$('#id4').val(c);



            });


       $('#deletebutton1').on('click', function(){
         $.ajaxSetup({
  headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

r1=  $('#id4').val();

  $.ajax({
                    type:'delete',
                    url:'deletedcastudent/'+r1,
                    success:function(response){
                        console.log(response.s);
$('#deletemodaldrug').modal('hide');

                        alert(response.message);
                        SelectAll();

                    }
                });
       });
      });
      </script>
      @endsection

