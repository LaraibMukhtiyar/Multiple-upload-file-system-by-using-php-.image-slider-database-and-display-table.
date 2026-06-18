<?php
ob_start(); 
include('dbconnection.php');

$message = "";

if (isset($_POST['submit'])) {
    if (!empty($_FILES['doc']['name'][0])) {
        $length = count($_FILES['doc']['name']);
        
        if (!is_dir('upload')) {
            mkdir('upload', 0777, true);
        }
        
        for ($i = 0; $i < $length; $i++) {
            $raw_filename = $_FILES['doc']['name'][$i];
            $tempname = $_FILES['doc']['tmp_name'][$i];
            
            $filename = mysqli_real_escape_string($conn, $raw_filename);
            $folderpath = mysqli_real_escape_string($conn, 'upload/' . $raw_filename);
            $current_time = date("Y-m-d H:i:s");
            
            if (!empty($raw_filename)) {
                if (move_uploaded_file($tempname, 'upload/' . $raw_filename)) {
                    $sql = "INSERT INTO savefile (fileupload, filepath, time) VALUES ('$filename', '$folderpath', '$current_time')";
                    mysqli_query($conn, $sql);
                }
            }
        }
        header("Location: index.php");
        exit();
    } 
} 
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>

    <div class="container">

        <div class="upload-container">
            <h2>FILE UPLOAD SYSTEM</h2>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="file" id="fileUpload" name="doc[]" multiple>
                    <button type="submit" name="submit" value="upload">upload</button>
                </div> 
            </form>
        </div>

        <h2>DASHBOARD</h2>

        <h3>Uploaded Images Gallery</h3>
        <div class="gallery-container">
            <?php
            $img_query = "SELECT * FROM savefile";
            $img_result = mysqli_query($conn, $img_query);
            $has_images = false;
            $image_list = [];

            if (mysqli_num_rows($img_result) > 0) {
                while ($img_row = mysqli_fetch_assoc($img_result)) {
                    $file_path = $img_row['filepath'];
                    
                    
                    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                    
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'])) {
                        $has_images = true;
                        $image_list[] = $img_row;
                    }
                }
            }

            if ($has_images) { ?>
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($image_list as $img) { ?>
                            <div class="swiper-slide">
                                <div class="gallery-item">
                                    <img src="<?php echo htmlspecialchars($img['filepath']); ?>" alt="image">
                                    <small><?php echo htmlspecialchars($img['fileupload']); ?></small>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            <?php } else {
                echo "<p class='no-data'>No images found or extensions don't match lowercased rules.</p>";
            } ?>
        </div>

        <div class="table-container">
            <h2>Upload File System</h2>
            
            <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>fileupload</th>
                        <th>FilePath </th>
                        <th>time </th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $query = "SELECT * FROM savefile";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['fileupload']); ?></td>
                            <td><?php echo htmlspecialchars($row['filepath']); ?></td>
                            <td><?php echo $row['time']; ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($row['filepath']); ?>" target="_blank" class="btn btn-view">View</a>
                                <a href="<?php echo htmlspecialchars($row['filepath']); ?>" download class="btn btn-download">Download</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='no-data'>No data found</td></tr>";
                }
                ?>
               </tbody>
            </table> 
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
      var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: false, 
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        breakpoints: {
          480: { slidesPerView: 2 },
          768: { slidesPerView: 3 },
          1024: { slidesPerView: 4 }
        }
      });
    </script>   

</body>
</html>