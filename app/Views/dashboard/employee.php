<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Employee Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
  .sidebar { height: 100vh; background: #a777e3; color: white; padding-top: 20px; }
  .sidebar a { color: white; display: block; padding: 12px 20px; }
</style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <nav class="col-md-2 sidebar">
      <h4 class="text-center">Employee</h4>
      <a href="#">Dashboard</a>
      <a href="#">My Tasks</a>
      <a href="#">Profile</a>
      <a href="#">Settings</a>
      <a href="/logout">Logout</a>
    </nav>
    <main class="col-md-10 p-4">
      <h3>Welcome, Employee</h3>
    </main>
  </div>
</div>
</body>
</html>
