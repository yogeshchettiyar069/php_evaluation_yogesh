<?php
session_start();

include 'db.php';

    if (! isset($_SESSION["id"])) {
        header("Location:login.php");
    }

$result = $conn->query("select * from menu_items");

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

        <style>
            .card-img-top{
                height: 200px;
            }
        </style>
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
            <div
                class="container"
            >
                <div
                    class="row justify-content-center align-items-center g-2"
                >
                <?php while ($row=$result->fetch_assoc()) {?>
                
                    <div class="col-3"><div class="card">
                        <img class="card-img-top" src="uploads/<?= $row["image"] ?>" alt="Title" />
                        <div class="card-body">
                            
                            <h4 class="card-title"><?= $row["item_name"] ?></h4>
                            <p class="card-text"><?= $row["description"] ?></p>
                          
                        </div>
                    </div>
                    </div>
                    <?php } ?>

                    
                </div>
                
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
