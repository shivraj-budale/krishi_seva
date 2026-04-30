<html>

<head>
    <link rel="stylesheet" type="text/css" href="css/design.css" />
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-grid.css" />
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-reboot.css" />
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-utilities.css" />

    <script type="text/javascript" src="bootstrap/js/bootstrap.js"></script>
    <script type="text/javascript" src="bootstrap/js/bootstrap.bundle.js"></script>


    <title>header</title>
</head>

<body>
    <div class="header_container" >
        <img src="assets/images/header.png" alt="logo" class="logo" ></img>
        <div class="menu_container">
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                aria-controls="offcanvasRight"
                style="font-size: large;font-weight:bold;width:150px;background-color:FFD700;color:46741D;">Menu</button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h5 id="offcanvasRightLabel">Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="list-group">
                        <a href="index.php" class="list-group-item list-group-item-action ">
                            Home
                        </a>
                        <a href="profile.php" class="list-group-item list-group-item-action">Profile</a>
                        <a href="registeration.php" class="list-group-item list-group-item-action">Sign Up</a>
                        <a href="login.php" class="list-group-item list-group-item-action">Sign In</a>
                
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenu2"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Crops
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                            <li><a class="dropdown-item" href="crops.php">Crops For Sale</a></li>
                            <li><a class="dropdown-item" href="add_crop.php">Add Crop For Sale</a></li>
                        </ul>

                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenu2"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Tractor Implements
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                            <li><a class="dropdown-item" href="part_for_rent.php">Add Tractor Implements For Rent</a></li>
                            <li><a class="dropdown-item" href="tractor_tool.php">available tractor Implements For Rent</a>
                            </li>
                        </ul>
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenu2"
                            data-bs-toggle="dropdown" aria-expanded="false" style="width: 369px;">
                            Tractor
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
                            <li><a class="dropdown-item" href="add_tractor.php">Add Tractor For Rent</a></li>
                            <li><a class="dropdown-item" href="tractor.php">Available Tractors For Rent </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>