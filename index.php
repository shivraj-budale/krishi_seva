<html>

<head>
    <title>Home</title>

    <link rel="stylesheet" type="text/css" href="css/design.css" />
</head>

<body>

    <?php
		require_once('header.php');
	  ?>

    <div class="main" style="min-height: 700px;">

        <br><br>
        <h1 class="title">Home Page</h1>
        <hr>
        <br>
        <h3 style="margin: 50px;">
          Welcome To Krishi Seva ! <br>
          We are Glad To Serve You
        </h3>
        <br>
        <video src="assets/videos/indexvideo.mp4" controls autoplay muted style="margin-left: 7%;"></video>
        <br>
        <br><br>
        <br>
        <div name="about_us" style="padding:20px;background-color:lightslategray;margin:10px;border-radius:30px;">
            <h2 style="text-align: center;color:white;font-weight:bold;">Features Provided By Us</h2>

<br>


            <div class="container px-4">
                <div class="row gx-5">
                    <div class="col" style="border-radius: 20px;">
                        <div class="p-3 border bg-light"  style="border-radius: 20px;">
                            <h4 style="text-align: center;font-weight:bold;">
                                Platfrom For Selling Crops
                            </h4><br>
                            <h5>
                            We Provide a Platform Where
                            The Farmer Can Register His Crop For Sale And They Will be Directly Reached By Whole Selers 
                             <br>
                                This Will Reduce the Mediator Cost
                                 And Lead to farmers growth in Income
                            </h5>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border bg-light"  style="border-radius: 20px;">
                            <h4 style="text-align: center;font-weight:bold;">
                                Platfrom For Renting Tractors
                            </h4><br>
                            <h5>
                            We Provide a Platform Where
                            the Farmers can List Their Tractors For Rent In their Locality
                            <br>
                            This Will Act as a Side Income
                            Source For them
                            </h5>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border bg-light"  style="border-radius: 20px;"> <h4 style="text-align: center;font-weight:bold;">
                                Platfrom For Renting Tractors Implements
                            </h4><br>
                            <h5>
                            As Today there Are Many Farmers
                            Who Own A Tractor But Cnat Afford to Buy All The Implements Of tractor. <br>
                            Because Of their High Prices. So here They can Take it For rent And It Will Also Act as A Side Income
                            For the Tractor Implements Owner. <br>
                            </h5></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div>
        <?php
		require_once('footer.php');
	  ?>
    </div>

</body>

</html>