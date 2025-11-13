<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/index.css">
</head>
<body class="bg-dark">
    <h1 class="text-center">Voting System</h1>
    <div class="bg-info">
        <h2 class="text-center">Register</h2>
        <div class="container">
            <form action="" class="form">
                <div class="mb-3">
                    <input type="text" class="inputs" name="username" 
                    placeholder="Enter your username" required="required">
                </div>
                <div class="mb-3">
                    <input type="text" class="inputs" 
                    placeholder="Enter your mobile number" name="mobile" required="required"
                    maxLength="10" minLength="10">
                </div>
                <div class="mb-3">
                    <input type="password" class="inputs" name="password" 
                    placeholder="Enter your password" required="required">
                </div>
                <div class="mb-3">
                    <input type="password" class="inputs" name="cpassword" 
                    placeholder="Confirm password" required="required">
                </div>
                <div class="mb-3">
                    <input type="file" class="inputs" name="photo" 
                    required="required">
                </div>
                <div class="mb-3">
                    <select name="std" id="" class="inputs">
                        <option class="inputs" value="group">Group</option>
                        <option class="inputs" value="voter">Voter</option>
                    </select>
                </div>

                <input type="submit" class="submit" value="Login"/>
               <div class="account-text"><p style="color: black;">Have an account? <a href="../">Login here</a></p></div>
                
                     
            
                
            </form>
        </div>
    </div>
</body>
</html>