<!DOCTYPE html>
<html>
<head>
    <title>My Internship Project</title>
    <style>
        body {
            font-family: Arial;
            background-color: #000;
            padding: 40px;
            text-align: center;
        }
        h1 {
            color: #0dd617ff;
            font-size: 50px;
        }
        h5{
            color : #0cf580ff;
        }
        h2{
            color:#2ff;
            margin : solid white 3px;
        }
        p {
            color: #f22;
            font-size: 45px;
        }
        #livetime {
            
            font-weight: bold;
            color: #f93;
            font-size: 40px;
        }
    </style>
</head>
<body>
    <?php
    date_default_timezone_set("Asia/Kolkata");
    echo "<h1>Hi , Welcome to My PHP and MySQL Internship Project!</h1>";
    echo "<p>Task 1: Local development environment setup successful.</p>";
    echo "<h5>Made by Sarc </h5>"
    ?>
    <p>Current Time: <span id="livetime"></span></p>

    <script>
        function updateTime() {
            let now = new Date();
            let formattedTime =
                now.getFullYear() + "-" +
                String(now.getMonth() + 1).padStart(2, '0') + "-" +
                String(now.getDate()).padStart(2, '0') + " " +
                String(now.getHours()).padStart(2, '0') + ":" +
                String(now.getMinutes()).padStart(2, '0') + ":" +
                String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById("livetime").textContent = formattedTime;
        }

        setInterval(updateTime, 1000);
        updateTime(); // Initial call to display time immediately
    </script>
    <?php
    echo "<h2>Task 1 Completed Server is Running</h2>"
     ?>
</body>
</html>