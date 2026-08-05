<?php
header("Content-type: text/css");
?>

<?php
// Definisi nilai dinamis
$primaryColor = "#009688";
$backgroundColor = "#f7f7f7";
$linkColor = "#555";
$linkHoverColor = "#009688";
?>

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: <?php echo $backgroundColor; ?>;
  color: #333;
}

.container {
  max-width: 800px;
  margin: 50px auto;
  text-align: center;
}

h1 {
  font-size: 2.5em;
  margin-bottom: 20px;
  color: <?php echo $primaryColor; ?>;
}

ul {
  list-style: none;
  padding: 0;
}

li {
  display: inline-block;
  margin-right: 20px;
}

a {
  text-decoration: none;
  color: <?php echo $linkColor; ?>;
  font-size: 1.2em;
  transition: color 0.3s ease;
}

a:hover {
  color: <?php echo $linkHoverColor; ?>;
}

.search-results table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

.search-results th, .search-results td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

.search-results tbody tr:nth-child(odd) {
  background-color: #f9f9f9;
}

.search-results tbody tr:hover {
  background-color: #e0f7fa;
}


table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

thead {
  background-color: <?php echo $primaryColor; ?>;
  color: #fff;
}

th, td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

/* Alternatif warna pada baris ganjil */
tbody tr:nth-child(odd) {
  background-color: #f9f9f9;
}

/* Hover efek pada baris */
tbody tr:hover {
  background-color: #e0f7fa;
}


form {
  max-width: 400px;
  margin: 20px auto;
}

label {
  display: block;
  margin-bottom: 8px;
}

input {
  width: 100%;
  padding: 8px;
  margin-bottom: 15px;
}

button {
  background-color: <?php echo $primaryColor; ?>;
  color: #fff;
  padding: 10px;
  border: none;
  cursor: pointer;
}

button:hover {
  background-color: <?php echo $linkHoverColor; ?>;
}

.success-message {
  background-color: #d4edda;
  color: #155724;
  padding: 10px;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
  margin-top: 20px;
}


/* Responsiveness for smaller screens */
@media only screen and (max-width: 600px) {
  h1 {
    font-size: 2em;
  }

  li {
    display: block;
    margin: 10px 0;
  }

  .result-item {
    margin: 10px 0;
  }
    th, td {
    padding: 6px;
  }

}
