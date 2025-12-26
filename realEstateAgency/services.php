<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>homepage</title>
    <?php 
    include_once('common/header.php');
    ?>

    <style>
        .bgimg{
            background-image: url(image/sample.jpg);
            height: 80vh;
            background-position: center;
            background-size: cover;
        }

        .box-width{
            width: 350px;
        }

        .select-width{
            width: 200px;
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="p-5 bgimg d-flex justify-content-center flex-column">
            <div class="text-white d-block m-5">
                <p class="fw-bold">Services</p>
                <h1 class="fw-bold">Services - All Services</h1>
            </div>
        </div>

        <div class="container my-5"> 
            <h1 class="fw-bold text-center">Featured Property Types</h1>
            <p class="text-muted text-center">Find All Type of Property</p>
            <div class="d-flex flex-wrap justify-content-center align-items-center p-2 bg-secondary rounded w-75 m-auto">
                <div class="select-width p-2 bg-light rounded m-2">
                    <p class="fw-bold text-center">Family House</p>
                    <p class="text-muted text-center">122 Property</p>
                </div>
                <div class="select-width p-2 bg-light rounded m-2">
                    <p class="fw-bold text-center">Family House</p>
                    <p class="text-muted text-center">122 Property</p>
                </div>
                <div class="select-width p-2 bg-light rounded m-2">
                    <p class="fw-bold text-center">Family House</p>
                    <p class="text-muted text-center">122 Property</p>
                </div>
                <div class="select-width p-2 bg-light rounded m-2">
                    <p class="fw-bold text-center">Family House</p>
                    <p class="text-muted text-center">122 Property</p>
                </div>
            </div>
        </div>           
    </div>
<?php require_once('common/footer.php');?>
</body>
</html>
