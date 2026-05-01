<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('jq/jquery.js') }}"></script>
    <title>Dominion City Academy- Asaba </title>
</head>
<style>
    /* body{background-color:lightgray;} */
    .teach, #grad, .teach1, .teach2, .teach3 {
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
                        margin-top: 7%;
                     
                    }
                    label{ font-size:15pt; font-variant: bold; }
                </style>
               <div class="container">

              
              <form method="POST" id="dcastud"  action="/loginalmighty" onsubmit="">
                @csrf
               <div class="container">
                
                <div class="row">
                  {{-- <img src="C:\Users\USER\Downloads\biz\farmland\public\images\phil.jpg" style='width:20%' alt=""> --}}
                <img src="{{ asset('images/dca.jpg') }}" style='max-width:20%; max-height:15%;margin:auto;'  alt=""> 
                  <h2 style= "text-align:center; color:#4A0000; font-size:20pt;">Dominion City Academy Enrolment </h2>
                 <p id="error1"></p>
                  <div class="col-md-4">
                 
                  @if(Session::has('fail'))
                 
                  <div> {{ Session::get('fail') }}</div>
                  @endif
                  <br> <label for="exampleInputPassword1" class="form-label"> Date</label>
                  <input type="date" id="username" name="Date" class="form-control" >
               <span class="text-danger error-text Date_error"></span>
               
                  </div>
                  <div class="col-md-4">
                 <br>   <label for="exampleInputPassword1" class="form-label">Surname</label>
                  <input type="text" id="password" name="Surname" class="form-control" >
               <span class="text-danger error-text Surname_error"></span>
                  </div>
                  <div class="col-md-4">
                 <br>   <label for="exampleInputPassword1" class="form-label">Other Names</label>
                  <input type="text" id="password" name="Other_Name" class="form-control" >
               <span class="text-danger error-text Other_Name_error"></span>

               
                  </div>
                </div>
                <div class="row">
                     <div class="col-md-12">
                   <br> <label for="exampleInputPassword1" class="form-label">Address</label>
                 
                    <input type="text" id="password" name="Address" class="form-control" >
               <span class="text-danger error-text Address_error"></span>
               
                  </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                     <br> <label for="exampleInputPassword1" class="form-label">Reasons for attending DCA</label>
   <select  id="sect" name='Reasons_for_attending_DCA' class="form-control">
                      <option value=""></option>
                                
                   
                      <option value="To_Experience_God_in_a_new_dimension">To_Experience_God_in_a_new_dimension</option>
                      <option value="To_Build_a_solid_foundation_for_these_last_days">To_Build_a_solid_foundation_for_these_last_days</option>
                      <option value="To_build_a_consistent_prayer_life">To_build_a_consistent_prayer_life</option>
                      <option value="To_get_answers_to_your_spiritual_answers">To_get_answers_to_your_spiritual_answers</option>
                      <option value="To_be_delivred_from _addiction_sins-and_curses">To_be_delivred_from _addiction_sins-and_curses</option>
                      <option value="To_grow_fellowship">To_grow_fellowship</option>
                      <option value="To_become_a_certified_member_of_dominion_city">To_become_a_certified_member_of_dominion_city</option>
                      <option value="To_qualify_to_join_a_department">To_qualify_to_join_a_department</option>
                      <option value="To_qualify_to_join_DLI_and_other_trainings">To_qualify_to_join_DLI_and_other_trainings</option>
                      <option value="To_be_a_leader_in_dominion_city">To_be_a_leader_in_dominion_city</option>
                      <option value="To_be_wedded_in_dominion_city">To_be_wedded_in_dominion_city</option>



 </select>
               <span class="text-danger error-text Reasons_for_attending_DCA_error"></span>

                
                    </div>
                      <div class="col-md-6">
                     <br> <label for="exampleInputPassword1" class="form-label">Email</label>
<input type="email" name="E_Mail" class='form-control' id="">
               <span class="text-danger error-text E_Mail_error"></span>
                
                    </div>
                </div>
              
                <div class="row">
                    <div class="col-md-6">
                   <br> <label for="exampleInputPassword1" class="form-label">Phone (WhatsApp)</label>
<input type="tel" name="Phone_Number" class='form-control' id="">
               <span class="text-danger error-text Phone_Number_error"></span>

                    </div>
                     <div class="col-md-6">
                   <br> <label for="exampleInputPassword1" class="form-label">Occupation</label>
<input type="text" name="Occupation" class='form-control' id="">
               <span class="text-danger error-text Occupation_error"></span>

                    </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                   <br> <label for="exampleInputPassword1" class="form-label">Gender</label>
                    <select name="Gender" id="sect" class="form-control">
                      <option value=""></option>
                 
                      <option value="Male">Male </option>
                   
                      <option value="Female">Female</option>
 </select>
               <span class="text-danger error-text Gender_error"></span>

                  </div>
                   <div class="col-md-3">
                   <br> <label for="exampleInputPassword1" class="form-label">Marital Status</label>
                    <select name="Marital_Status" id="sect" class="form-control">
                      <option value=""></option>
                 
                      <option value="Single">Single </option>
                   
                      <option value="Married">Married</option>
                      <option value="Divorced">Divorced</option>
                      <option value="Seperated">Seperated</option>


 </select>
               <span class="text-danger error-text Marital_Status_error"></span>

                  </div>
                  <div class="col-md-3">
                   <br> <label for="exampleInputPassword1" class="form-label">Date of Birth </label>
                   <input type="date" class='form-control' name="Date_of_Birth" id="">
               <span class="text-danger error-text Date_of_Birth_error"></span>

                  </div>
                </div>
                  <div class="row">
                  <div class="col-md-12 teach">
                    <br> <label for="exampleInputPassword1" class="form-label">Arms </label>
                     <select name="arm" id="sect1" class="form-control">
                      {{-- <select name="Class_addmission" class="form-control" id="classAddmission"> --}}
                      <option value=""></option>
                
                  <option value="Basic">Basic</option>
                  <option value="Advance">Advance</option>
                 
 {{-- </select> --}}
     </select>
  </select>
                   </div></div>
                   
                   <div class="row">
<div class="col-md-4">
                    <br> <label for="exampleInputPassword1" class="form-label">Are you born again </label>
  <select name="Born_Again" id="sect" class="form-control">
                      <option value=""></option>
                 
                      <option value="Yes">Yes </option>
                   
                      <option value="No">No</option>
                   


 </select>
               <span class="text-danger error-text Born_Again_error"></span>

</div>
         <div class="col-md-4">
                    <br> <label for="exampleInputPassword1" class="form-label">When</label>
  <input type="date" name="When" class='form-control' id="">
</div>           
           
  <div class="col-md-4">
                    <br> <label for="exampleInputPassword1" class="form-label">Have you done water baptism by immersion</label>
  <!-- <input type="date" name="" class='form-control' id=""> -->
    <select name="Water_Baptism" id="sect" class="form-control">
                      <option value=""></option>
                 
                      <option value="Yes">Yes </option>
                   
                      <option value="No">No</option>
                   


 </select>
               <span class="text-danger error-text Water_Baptism_error"></span>

</div>   </div>
  <div class="row">
                  <div class="col-md-6">
                     <br> <label for="exampleInputPassword1" class="form-label"> DCA class type</label>

<select name="DCA_Class_Type" id="" class='form-control'>
  <option value=""></option>
   <option value="Regular">Regular (5pm daily for two weeks)</option>
   <option value="Excutive">Regular (9am every Sunday morning)</option>
 
</select>
               <span class="text-danger error-text DCA_Class_Type_error"></span>

                  </div>
                   <div class="col-md-6">
                     <br> <label for="exampleInputPassword1" class="form-label"> Name and phone number of next of kin</label>
<input type="text" name="Next_of_Kin_Details" id="" class='form-control'>
               <span class="text-danger error-text Next_of_Kin_Details_error"></span>

                   </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                     <br> <label for="exampleInputPassword1" class="form-label"> Select Department(s)</label>

<select name="Church_Department[]" id="" class='form-control' multiple>
   <option value="Ushering">Ushering</option>
   <option value="Protocol">Protocol</option>
   <option value="Children">Children</option>
   <option value="Media">Media</option>
   <option value="Teens">Teens</option>
   <option value="Medical">Medical</option>
   <option value="Teens">Teens</option>
   <option value="Decoration">Decoration</option>
   <option value="Hospitality">Hospitality</option>
   <option value="Information">Information</option>
   <option value="Creative">Creative</option>
   <option value="Intercessory">Intercessory</option>
   <option value="Consolidation">Consolidation</option>
   <option value="Technical_and_Sound">Technical_and_Sound</option>
   <option value="Social_Media">Social_Media</option>
   <option value="Greeters">Greeters</option>
   <option value="Music">Music</option>



 
</select>
               <span class="text-danger error-text Church_Department_error"></span>

                  </div>
                </div>
                   <div class="row">

                    
                   </div>
                   <div class="row">

                    
                   </div>
                   <div class="row">

                   </div>
                   <div class="row">

                  
                  
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <br>  <button type="submit" style="background-color:#4A0000;color:white;" id="submit" class="btn btn- form-control">Save </button>

                  </div>
                </div>
                </div>
                
               </div>
                
               
               
                
                
      
              </form>
               </div> 
            {{-- </div>
            
          </div>
        </div> --}}
      
      </div>
      <script>
       $(document).ready(function(){
        $('#sect1').on('change', function(){
          x=$('#sect1').val();
          if (x=='secondary'){
            $('.teach1').show();
            $('.teach2').hide();
            $('.teach3').hide();

          }else if(x=='primary'){
            $('.teach1').hide();
            $('.teach2').show();
            $('.teach3').hide();

          }else if(x=='nursery'){
            $('.teach1').hide();
            $('.teach2').hide();
            $('.teach3').show();

          }else{
            $('.teach1').hide();
            $('.teach2').hide();
            $('.teach3').hide();
          }
        })
    
    $('#sect').on('change', function(){

     x= $('#sect').val();
     if(x=='teacher'){
      $('.teach').show();
     } else{
      $('.teach').hide();
      $('.teach1').hide();
      $('.teach2').hide();
      $('.teach3').hide();



     }
    });

$('#teacher').on('change', function(){
  x=$('#teacher').val();
  if(x=='class'){
$('#grad').show();
  } else{
$('#grad').hide();

  }

})

        $(document).on('click', "#submit", function(e){
      
          e.preventDefault();
          // alert('welcome to science');
          $.ajax({
          type:"Post",  
          // url:"/login",
          url:'savedcastudent',
          data: $('#dcastud').serialize(),
          dataType: "json",
          success:function(response){
            console.log(response.errors);
                 if(response.status=='400'){
            $('#error1').html('');

            $('#error').html('');
            $('#error').addClass('alert alert-danger');
            $('.error-text').text(''); // clear old errors

$.each(response.errors, function(key, value){
    $('.' + key + '_error').text(value[0]);
});
            // $.each(response.errors, function(key, item){
            //     $('#error').append('<li>'+item+'</li>');
            // });
            $('#regno').attr('disabled', true);

        }else {
         $('.error-text').text('');

            $('#error1').html('');
            $('#error1').addClass('alert alert-success');
            $('#error1').text(response.message);
            // $('#regno').attr('disabled', true);

            $('#dcastud').get(0).reset();
            // $('#pname').val(' ');
        }
          }
        });
        });
      });
      </script>
</body>
</html>