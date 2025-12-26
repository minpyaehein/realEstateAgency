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
                <p class="fw-bold">Contact Us</p>
                <h1 class="fw-bold">Get Helps & Friendly Support</h1>
            </div>
        </div>
        
        <div class="d-flex justify-content-center align-items-center my-5">
            <form action="" class="shadow-sm w-75 p-5">
                <div class="row">
                <label for="" class="form-label">Fillup The Form</label>
                    <div class="col-12 col-md-6 my-3">
                        <input type="text" name="" id="" placeholder="Name" class="form-control">
                    </div>
                    <div class="col-12 col-md-6 my-3">
                        <input type="email" name="" id="" placeholder="Email" class="form-control">
                    </div>
                </div>
                <input type="email" name="" id="" placeholder="Subject" class="form-control mb-3">
                <textarea class="form-control my-3" id="" rows="5"></textarea>
                <div class="btn btn-success">Submit Request</div>
            </form>
        </div>
    </div>

<?php require_once('common/footer.php');?>
</body>
</html>