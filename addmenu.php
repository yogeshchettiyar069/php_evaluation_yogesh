<?php
session_start();
include "db.php";
if(! isset($_SESSION["id"])){
    header("location:login.php");
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $item_name = $_POST["item_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $category = $_POST["category"];
    $image_name = $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/$image_name");

    $sql=$conn->prepare("insert into menu_items(item_name , description, price, category, image) values (?,?,?,?,?)");
    $sql->bind_param("ssdss", $item_name , $description , $price , $category, $image_name);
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <h4>Hello, <?php echo $_SESSION["name"] ?></h4>
                    </a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="home1.php" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="addmenu.php">Add Menu Item</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="viewmenu.php">View Menu</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="pdf.php">Export Data</a>
                            </li>

                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php>
                           
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
           <h1 style="text-center">Add a Dish</h1>
           
           <div
            class="container border shadow rounded p-5 col-5 text-center"
           >
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="item_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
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
                    />
                   
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input
                        type="number"
                        class="form-control"
                        name="price"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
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
                    />
                   
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Choose file</label>
                    <input
                        type="file"
                        class="form-control"
                        name="image"
                        id=""
                        placeholder=""
                        aria-describedby="fileHelpId"
                    />
                    
                </div>
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Add
                </button>
                <a
                    name=""
                    id=""
                    class="btn btn-primary"
                    href="dashboard.php"
                    role="button"
                    >View List</a
                >
                
                
                
                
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
