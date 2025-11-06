<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Sign Up</title>
</head>
<body>
  <h1>Buat Akun Baru</h1>
  <h3>Sign Up Form</h3>
  <form action={{ route("welcome") }}>
    <label for="">First Name</label><br><br>
    <input type="text" id="first_name" name="first_name"><br><br>

    <label for="">Last Name</label><br><br>
    <input type="text" id="last_name" name="last_name"><br><br>

    <label for="gender">Gender</label><br><br>
    <input type="radio" name="pilihan" id="gender"> Male <br>
    <input type="radio" name="pilihan" id="gender"> Female <br>
    <input type="radio" name="pilihan" id="gender"> Other <br> <br>
    <label for="">Nationality</label> <br><br>
    <select name="nationality" id="">
      <option value="Indonesia">Indonesia</option>
      <option value="Malaysia">Malaysia</option>
      <option value="Thailand">Thailand</option>
      <option value="Brunei">Brunei</option>
      <option value="Kamboja">Kamboja</option>
      <option value="Arab Saudi">Arab Saudi</option>
    </select>
    <br> <br>
    <label for="">Language Spoken</label> <br><br>
    <input type="checkbox"> Bahasa Indonesia <br>
    <input type="checkbox"> English <br>
    <input type="checkbox"> Other <br>
    <br>
    <label for="">Bio</label> <br>
    <textarea name="bio" id=""></textarea>
    <br>
    <input type="submit" value="Sign Up">

  </form>
</body>
</html>