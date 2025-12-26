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
                <p class="fw-bold">About Us</p>
                <h1 class="fw-bold">About Us - Who We Are?</h1>
            </div>
        </div>
        
        <div class="d-flex justify-content-center align-items-center my-5">
            <div class="row w-75">
                <div class="col-12 col-md-6">
                    <img src="image/sample.jpg" alt="" class="w-75">
                </div>
                <div class="col-12 col-md-6 p-3">
                    <div class="mb-3">
                    <div class="fs-3 fw-bold">Our Agency Story</div>
                    <div class="text-muted">Check out our company story and work process</div>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto modi nulla repellat facere debitis, doloremque repudiandae nobis quod consequatur, deserunt officiis nam sint est laudantium iusto eum dolorem ipsa doloribus?
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam eos quam nostrum, aliquam ipsum ea esse labore non odit, facere dolorem recusandae voluptatum veniam ratione molestiae dolorum cupiditate impedit tenetur?Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus, fugiat animi maiores esse voluptatibus quisquam numquam asperiores fuga nemo laborum blanditiis suscipit, aspernatur consectetur dolorum totam harum minima architecto ut.
                    </p>
                </div>
            </div>
        </div>
    </div>

<?php require_once('common/footer.php');?>
</body>
</html>