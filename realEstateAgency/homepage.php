<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>homepage</title>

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

<?php 
    include_once('common/header.php');
?>

    <div class="container-fluid p-0">
        <div class=" bgimg d-flex justify-content-center align-items-center flex-column">
            <div class="text-white d-block">
                <h1 class="fw-bold text-center">Search Your Next Home</h1>
                <p class="text-center fw-bold">Find new & featured property located in your local city.</p>
            </div>

            <div class="w-75">
                <form action="" >
                    <div class="row bg-white p-3 rounded">
                        <div class="col-6 col-lg-4">
                            <label for="" class="form-label text-muted">City/Street</label>
                            <select class="form-select">
                            <option selected>location</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="col-6 col-lg-4">
                            <label for="" class="form-label text-muted">Property Type</label>
                            <select class="form-select">
                            <option selected>Property Type</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="col-3">
                            <label for="" class="form-label text-muted">Price Range</label>
                            <select class="form-select">
                            <option selected>Price Range</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="col-1 d-flex align-items-end">
                            <a href="" class="btn btn-success">Search</a>
                        </div>
                    </div>
                </form>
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

        <div class="container my-5">
            <h1 class="fw-bold text-center">Featured Property Types</h1>
            <p class="text-muted text-center">Find All Type of Property</p>
            <div class="d-flex flex-wrap justify-content-center p-5 pt-2 w-100">
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Rent</div>
                    <div class="fs-5">Flag</div>
                    <div class="text-muted">36th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000 Kyats</div><span class="fw-bold text-muted"> / Month</span>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Sale</div>
                    <div class="fs-5">Home</div>
                    <div class="text-muted">47th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000,000 Kyats</div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Rent</div>
                    <div class="fs-5">Flag</div>
                    <div class="text-muted">36th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000 Kyats</div><span class="fw-bold text-muted"> / Month</span>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Rent</div>
                    <div class="fs-5">Flag</div>
                    <div class="text-muted">36th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000 Kyats</div><span class="fw-bold text-muted"> / Month</span>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Rent</div>
                    <div class="fs-5">Flag</div>
                    <div class="text-muted">36th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000 Kyats</div><span class="fw-bold text-muted"> / Month</span>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5">
                    <img src="image/sample.jpg" alt="" class="w-100">
                    <div class="p-1">
                    <div class="rounded p-1 bg-secondary w-25 m-2 text-center fw-bold text-white">For Rent</div>
                    <div class="fs-5">Flag</div>
                    <div class="text-muted">36th street, Yangon</div>
                    </div>
                    <div class="btn btn-success rounded-pill w-50 my-3">200,000 Kyats</div><span class="fw-bold text-muted"> / Month</span>
                </div>
            </div>
        </div>
           
        <div class="container my-5">
            <h1 class="fw-bold text-center">Our Featured Agents</h1>
            <p class="text-muted text-center">Find All Type of Property</p>
            <div class="d-flex flex-wrap justify-content-center p-5 pt-2 w-100">
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
                <div class="box-width shadow-sm bg-light rounded m-2 mb-5 p-3">
                    <div class="d-flex justify-content-center">
                    <img src="image/sample.jpg" alt="" class="w-25 rounded-circle">
                    </div>
                    <div class="p-3 text-center">
                    <div class="text-muted">Chaungzon, Mon<br>linhtet322@gmail.com</div>
                    <div class="fs-4">Lin Htet</div>
                    <div class="btn btn-success rounded w-50 my-3">Message</div>
                    </div>
                </div>
            </div>
        </div>
           
    </div>

<?php require_once('common/footer.php');?>
</body>
</html>
