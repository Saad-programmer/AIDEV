<?php include("../assets/noSessionRedirect.php"); ?>

<?php include("./verifyRoleRedirect.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="shortcut icon" href="../images/logo.png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>


    <!-- Add FontAwesome for the specific icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <link rel="shortcut icon" href="../images/1.png">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <style>
        body {
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        header {
            position: relative;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .exam {
            display: flex;
            align-items: center;
            flex-direction: column;
            height: 80vh;
            width: 80%;
            margin: auto;
        }

        /* New styles for centered icons */
        .center-icons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin-top: 2rem;
        }

        .center-icons .icon {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f0f0;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            font-size: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .center-icons .icon:hover {
            background-color: #e0e0e0;
            transform: scale(1.1);
        }

        .icon-title {
            font-size: 14px;
            text-align: center;
            margin-top: 5px;
            opacity: 0;
            position: absolute;
            top: 120%; /* Position it below the icon */
            transition: opacity 0.3s ease;
        }

        .center-icons .icon:hover .icon-title {
            opacity: 1;
            animation: fadeIn 0.3s forwards;
        }

        /* Animation for the icon name */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        body{overflow: hidden;}
        header{position: relative;}
        .exam{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            height: 80vh;
            width: 80%;
            margin: auto;
        }
        .btn {
  background-color: DodgerBlue;
  border: none;
  color: white;
  padding: 10px 20px;
  cursor: pointer;
  font-size: 10px;
  border-radius: 3px;
  text-decoration: none;
}





body {
    -ms-overflow-style: none;  /* Internet Explorer 10+ */
    scrollbar-width: none;  /* Firefox */
}
body::-webkit-scrollbar { 
    display: none;  /* Safari and Chrome */
}

/* Darker background on mouse-over */
.btn:hover {
  background-color: RoyalBlue;
}

.btn a{
    color: white;
    font-size: 20px;
}
#myInput {
  background-image: url('search.svg'); /* Add a search icon to input */
  background-position: 5px 2px; /* Position the search icon */
  background-repeat: no-repeat; /* Do not repeat the icon image */
  width: 80%; /* Full-width */
  font-size: 16px; /* Increase font-size */
  padding: 12px 20px 12px 40px; /* Add some padding */
  border: 1px solid #ddd; /* Add a grey border */
  margin-bottom: 12px; /* Add some space below the input */
  margin-top: 30px;
  margin-left: 150px;
}

#myTable {
  border-collapse: collapse; /* Collapse borders */
  width: 80%; /* Full-width */
  border: 1px solid #ddd; /* Add a grey border */
  font-size: 18px; /* Increase font-size */
  border: #bdc3c7 1px solid;
  margin-left: 150px;
}

#myTable th, #myTable td {
  text-align: left; /* Left-align text */
  padding: 10px; /* Add padding */
}

#myTable tr {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd;
}
#myTable th, #myTable td.theme-toggler {
  text-align: left; /* Left-align text */
  padding: 10px; /* Add padding */
  background-color: black;
  color: white;
}

#myTable tr.theme-toggler {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd;
  background-color: #363949;
}

 #myTable tr:hover{
    background-color: #779ca6;
 }
@media only screen and (max-width: 768px){
    #myTable {
        width: 100%;
        margin: 0%;
        font-size: 12px;
        flex: auto;
        position: absolute;
    }
    #myInput{
        width: 100%;
        margin: 0%;
    }
}

        
    </style>
</head>

<body style="overflow-y: scroll;">

    <header>
    <div class="logo" title="University Management System">
            <img src="../images/this.jpg" alt="Logo" class="large-image">
            <h2>AI<span class="danger">&</span>DEV</h2>
        </div>
        <div class="navbar">
        <a href="index.php">
                <span class="material-icons-sharp">home</span>
                <h3>Home</h3>
            </a>
            <a href="timetable.php" onclick="timeTableAll()">
                <span class="material-icons-sharp">today</span>
            </a>
            <a href="exam.php">
                <span class="material-icons-sharp">grid_view</span>
            </a>
            <a href="workspace.php">
                <span class="material-icons-sharp">description</span>
            </a>
            <a href="password.php">
                <span class="material-icons-sharp">password</span>
                <h3>Change Password</h3>
            </a>
            <a href="logout.php">
                <span class="material-icons-sharp" onclick="">logout</span>
                <h3>Logout</h3>
            </a>
        </div>
        <div id="profile-btn">
            <span class="material-icons-sharp">person</span>
        </div>
        <div class="theme-toggler">
            <span class="material-icons-sharp active">light_mode</span>
            <span class="material-icons-sharp">dark_mode</span>
        </div>

    </header>

    <main>
        <!-- Centered icons section -->
        <div class="center-icons">
            <!-- Facebook Icon -->
            <div class="icon">
                <a href="https://ai-devsm.rf.gd/">
                    <i class="fab fa-facebook-f"></i>
                    <div class="icon-title">AI&DEV-Social</div>
                </a>
            </div>
            <!-- YouTube Icon -->
            <div class="icon">
                <a href="https://aidev.kesug.com/">
                    <i class="fab fa-youtube"></i>
                    <div class="icon-title">YouTube</div>
                </a>
            </div>
            <!-- Linux Icon (using Linux logo) -->
            <div class="icon">
                <a href="https://wolf-os.vercel.app/">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/35/Tux.svg" alt="Linux" style="width: 40px; height: 40px;">
                    <div class="icon-title">Linux</div>
                </a>
            </div>
        </div>
    </main>

</body>

<script src="app.js"></script>

</html>
