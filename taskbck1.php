<html>
<body>
    <form action="task1.php" method="Post">
    name:<input type="text" name="name"><br>
    email:<input type="text" name="email"><br>
    course:<select name="course">
        <option value="PHP">PHP</option>
        <option value="HTML">HTML</option>
        <option value="CCC">CCC</option>
        <option value="JAVASCRIPT">JAVASCRIPT</option><br>
</select><br>
rating:
         <input type="radio" name="rating" value="1">1
         <input type="radio" name="rating" value="2">2
         <input type="radio" name="rating" value="3">3
         <input type="radio" name="rating" value="4">4
         <input type="radio" name="rating" value="5">5<br>
         comments:<br>
         <textarea name="comments"></textarea>
         <input type="checkbox" name="teams">i agree to the terms<br>
         <input type="submit" value="submit feedback">
    </form>
</body>