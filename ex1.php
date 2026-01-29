
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AJAX Form Submit</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

  <h2>Submit Data</h2>

  <form id="myForm">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Age:</label>
    <input type="number" name="age" required><br><br>

    <button type="submit">Submit</button>
  </form>

  <div id="response"></div>

  <script>
    $("#myForm").submit(function(e) {
      e.preventDefault();

      $.ajax({
        url: 'insert.php',
        type: 'POST',
        data: $(this).serialize(),
        success: function(response) {
          $('#response').html(response);
          $('#myForm')[0].reset(); // clear the form
        }
      });
    });
  </script>

</body>
</html>
