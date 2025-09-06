<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    
</head>
<body>
  
        <h1>Student Registration Form</h1>
        
        <form action="process.php" method="POST">
           
            <label for="name">Student Name:</label>
            <input type="text" id="name" name="name" required>
            <br> <br>

            <label for="mobile">Mobile no.:</label>
            <input type="text" id="mobile" name="mobile" value="+95-" required>
            <br> <br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br> <br>
                
            <label>Gender:</label>
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <br> <br>
                
            <label>Department:</label>
            <label><input type="radio" name="department" value="English" require checked> English</label>
            <label style="margin-left:16px;"><input type="radio" name="department" value="Computer" require> Computer</label>
            <label style="margin-left:16px;"><input type="radio" name="department" value="Business" require> Business</label>
            <br><br>

            <label for="address">Address:</label>
            <br> 
            <textarea id="address" name="address" rows="3" required></textarea>
            <br> <br>
            <button type="submit">Register</button>
            <br> <br>
        </form>
        
        
            <a href="view.php">View All Registered Students</a>
      
    
</body>
</html>