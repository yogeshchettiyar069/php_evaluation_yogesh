<?php
session_start();
include "db.php";
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $sql = $conn -> prepare("select * from menu_items where id = ?");
    $sql -> bind_param("i", $id);
    $sql -> execute();
    $user = $sql -> get_result() -> fetch_assoc();
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $item_name = $_POST["item_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $category = $_POST["category"];
    
    $sql=$conn->prepare("update menu_items set item_name = ? , description = ? , price = ?, category = ? where id = ?");
    $sql->bind_param("ssdsi", $item_name,$description,$price,$category,$id);
    if ($sql->execute()) {
        header("Location:dashboard.php");
    }

}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h1 class="text-center">Edit Menu</h1>
            <div
                class="container text-center col-5 p-5 border shadow rounded"
            >
               <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Menu Item</label>
                    <input
                        type="text"
                        class="form-control"
                        name="item_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value=<?= $user["item_name"]  ?>
                    />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <input
                        type="text"
                        class="form-control"
                        name="description"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value=<?= $user["description"]  ?>
                    />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input
                        type="text"
                        class="form-control"
                        name="price"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value=<?= $user["price"]  ?>
                    />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Category</label>
                    <input
                        type="text"
                        class="form-control"
                        name="category"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        value=<?= $user["category"]  ?>
                    />
                </div>
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Edit
                </button>
                
                
               </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
