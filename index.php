<!DOCTYPE html>
<html>
<head>
    <title>Biblioteka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Dodaj knjigu</h2>
<form method="POST" action="index.php?action=store" onsubmit="return validateForm()">
    <input type="text" name="title" placeholder="Naslov" class="form-control mb-2" required>
    <input type="text" name="author" placeholder="Autor" class="form-control mb-2" required>
    <input type="number" name="category_id" placeholder="ID kategorije" class="form-control mb-2" required>
    <button type="submit" name="submit" class="btn btn-primary">Dodaj</button>
</form>

<h2 class="mt-4">Lista knjiga</h2>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Naslov</th>
        <th>Autor</th>
        <th>Kategorija</th>
        <th>Akcija</th>
    </tr>

    <?php while($row = $books->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['title'] ?></td>
        <td><?= $row['author'] ?></td>
        <td><?= $row['category'] ?></td>
        <td>
            <a href="index.php?action=delete&id=<?= $row['id'] ?>" 
               onclick="return confirmDelete()" 
               class="btn btn-danger">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function confirmDelete() {
    return confirm("Da li ste sigurni?");
}

function validateForm() {
    let title = document.querySelector("input[name='title']").value;
    if(title.length < 2) {
        alert("Naslov mora imati bar 2 karaktera");
        return false;
    }
    return true;
}
</script>

</body>
</html>