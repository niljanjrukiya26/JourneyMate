<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Adding Google Font -->
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <style>
      .custom-font {
        font-family: "Roboto", sans-serif;
      }
    </style>
    <title>Create an Account</title>
  </head>
  <body>
  <?php
    include 'connection.php';
    if(isset($_POST['submit'])){
      $insertdata = true;
      $name= $_POST['name'];
      $username = $_POST['username'];
      $email = $_POST['email'];
      $mobileno = $_POST['mobileno'];
      $password = $_POST['password'];
      $confirmpassword = $_POST['confirmpassword'];
      $nameRegex = '/^[a-zA-Z\s]+$/';
      $usernameRegex = '/^[a-zA-Z0-9_]+$/';
      $emailRegex = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
      $mobileRegex = '/^[0-9]{10}$/';
      $emailmessage = false;
      $mobilenomessage = false;
      $usernamemessage = false;
      $emptyname = $emptyusername = $emptyemail = $emptymobileno = $emptypassword = false;
      $invalidname = $invalidusername = $invalidemail = $invalidmobileno = false;
      $passlengtherror = $passuppercaseerror = $passlowercaseerror = $passdigiterror = $passspecialerror = $confirmpassworderror = false;
      // name check
      if(empty($name)){
        $emptyname = true;
        $insertdata = false;
      }else if(!preg_match($nameRegex, $name)){
        $invalidname = true;
        $insertdata = false;
      }

      // username check
      if(empty($username)){
        $emptyusername = true;
        $insertdata = false;
      }else if(!preg_match($usernameRegex, $username)){
        $invalidusername = true;
        $insertdata = false;
      }

      // email check
      if(empty($email)){
        $emptyemail = true;
        $insertdata = false;
      }else if(!preg_match($emailRegex, $email)){
        $invalidemail = true;
        $insertdata = false;
      }

      // mobile number check
      if(empty($mobileno)){
        $emptymobileno = true;
        $insertdata = false;
      }else if(!preg_match($mobileRegex, $mobileno)){
        $invalidmobileno = true;
        $insertdata = false;
      }

      // password check
      if(empty($password)){
        $emptypassword = true;
        $insertdata = false;
      }else{
        if(strlen($password) < 8 || strlen($password) > 15){
          $passlengtherror = true;
          $insertdata = false;
        }
        if(!preg_match('/[A-Z]/', $password)){
          $passuppercaseerror = true;
          $insertdata = false;
        }
        if(!preg_match('/[a-z]/', $password)){
          $passlowercaseerror = true;
          $insertdata = false;
        }
        if(!preg_match('/[0-9]/', $password)){
          $passdigiterror = true;
          $insertdata = false;
        }
        if(!preg_match('/[^A-Za-z0-9]/', $password)){
          $passspecialerror = true;
          $insertdata = false;
        }
      }

      // confirm password check
      if($password != $confirmpassword){
        $confirmpassworderror = true;
        $insertdata = false;
      }

      $emailchecksql = "SELECT * from users where email = '$email'";
      $emailcheckresult = mysqli_query($conn,$emailchecksql);
        if(mysqli_num_rows($emailcheckresult)>0){
            $emailmessage = true;
            $insertdata = false;
        }

        $mobilenochecksql = "SELECT * from users where mobileno = '$mobileno'";
        $mobilenoresult = mysqli_query($conn,$mobilenochecksql);
        if(mysqli_num_rows($mobilenoresult)>0){
            $mobilenomessage = true;
            $insertdata = false;
        }

        $usernamesql = "SELECT * from users where username = '$username'";
        $usernameresult = mysqli_query($conn,$usernamesql);
        if(mysqli_num_rows($usernameresult)>0){
            $usernamemessage = true;
            $insertdata = false;
        }

        
          if(isset($_POST['submit'])){
            if($insertdata){
            session_start();
            session_unset();
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['mobileno'] = $mobileno;
            $_SESSION['name'] = $name;
            $_SESSION['password'] = $password;
            header("Location:signupotp.php");
            exit();
            }
          }
        }

    ?>
    <div class="h-screen lg:p-16 lg:m-0 lg:bg-[#003366] bg-slate-200">
      <div class="h-full m-0 rounded-[15px] flex lg:flex-row flex-col">
        <!-- Welcome Message -->
        <div
          class="lg:w-3/5 h-1/3 lg:h-full flex items-center justify-center p-6 pt-20 pb-20 lg:p-10 bg-[#003366] text-white"
        >
          <div class="lg:p-10 p-3 sm:p-6">
            <h1 class="lg:text-5xl text-4xl font-bold">
              <div>Welcome to</div>
              <div>JourneyMate!🚆</div>
            </h1>
            <p class="mt-4 lg:text-xl text-base text-justify">
              Plan your perfect journey with ease! Book tickets, check
              schedules, and manage your travels all in one place.
            </p>
          </div>
        </div>

        <!-- Create an Account Form -->
        <div
          class="lg:w-2/5 h-2/3 lg:h-full flex items-center justify-center rounded-r-[15px] lg:py-16 lg:px-16 px-8 py-12"
        >
          <div
            class="bg-white p-8 py-12 rounded-lg border border-gray-300 shadow-lg custom-font"
          >
            <h1 class="p-1 text-[1.65rem] font-semibold">Create an Account</h1>
            <form action="" method="POST" class="pt-6">
              <div class="p-1">
                <input
                  type="text"
                  placeholder="Full Name"
                  name='name'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:w-[300px]"
                />
                <?php 
                if(isset($_POST['submit'])){               
                if($emptyname){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Your Name</div>";
                }
                if($invalidname){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Valid Name</div>";
                    }
                }
                ?>
              </div>
              <div class="p-1">
                <input
                  type="text"
                  placeholder="Username"
                  name='username'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
                <?php 
                if(isset($_POST['submit'])){
                if($emptyusername){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Your User Name</div>";
                }
                if($invalidusername){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Valid User Name</div>";
                    }
                
                if($usernamemessage){
                    echo "<div class='text-red-700 text-sm'>*User Name already exist</div>";
                }
              
                }
                ?>
              </div>


              <div class="p-1">
                <input
                  type="text"
                  placeholder="Email"
                  name='email'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />


                <?php 
                if(isset($_POST['submit'])){               
                if($emptyemail){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Your Email</div>";
                }
                if($invalidemail){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Valid Email</div>";
                 
                    }
                
                if($emailmessage){
                    echo "<div class='text-red-700 text-sm'>*Email already exist</div>";
              
                }
            
            }
                ?>
              </div>
              <div class="p-1">
                <input
                  type="text"
                  placeholder="Mobile Number"
                  name='mobileno'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
                <?php 
                if(isset($_POST['submit'])){               
                if($emptymobileno){
                    echo "<div class='text-red-700 text-sm'>*Please Enter Your Mobile Number</div>";
                }
                if($invalidmobileno){
                  echo "<div class='text-red-700 text-sm'>*Please Enter only 10 digit Mobile Number </div>";
               }
              if($mobilenomessage){
                    echo "<div class='text-red-700 text-sm'>*Mobile Number already exist</div>";
                }
              
              }
                ?>
              </div>
              <div class="p-1">
                <input
                  type="password"
                  placeholder="Password"
                  name='password'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
                <?php
                if(isset($_POST['submit'])){
                    if($emptypassword){
                        echo "<div class='text-red-700 text-sm'>*Please Enter Your Password</div>";
                    }
                        if($passlengtherror){
                            echo "<div class='text-red-700 text-sm'>*Password must be between 8 to 15 characters</div>";
                        }
                        if($passuppercaseerror){
                            echo "<div class='text-red-700 text-sm'>* At least one uppercase letter</div>";
                        }
                        if($passlowercaseerror){
                            echo "<div class='text-red-700 text-sm'>* At least one lowercase letter</div>";
                        }
                        if($passdigiterror){
                            echo "<div class='text-red-700 text-sm'>* At least one digit</div>";
                        }
                        if($passspecialerror){
                            echo "<div class='text-red-700 text-sm'>* At least one special character</div>";
                        }
                    }
                  
                
                ?>
              </div>
              <div class="p-1">
                <input
                  type="password"
                  placeholder="Confirm Password"
                  name='confirmpassword'
                  class="w-full py-0.5 px-2 rounded-[10px] border border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
                <?php
                if(isset($_POST['submit'])){;
                    if($confirmpassworderror){
                        echo "<div class='text-red-700 text-sm'>*Password not match</div>";
                    }
                }
                ?>
              </div>
              <div class="px-1 py-2">
                <button
                  type="submit"
                  name='submit'
                  class="p-1 rounded-[5px] w-full text-white bg-[#003366]"
                >
                  Submit
                </button>
                </div>
              <p class="pt-4 text-sm text-gray-600 text-center">
                Already have an account?
                <a
                  href="login.php"
                  class="text-blue-600 hover:text-blue-800 font-semibold"
                >
                  Log In
                </a>
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
