<?php
require_once('header.php');
require_once('nav.php');
?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <br><br>
        <div class="content">
            <div class="container">
                <div class="page-title">
                    <ol class="breadcrumb">
                        <li>
                            <a href="dashboard.php">
                                <em class="fa fa-home"></em>
                            </a>
                        </li>
                        <li class="active">
                            <p3> / معلومات عنا  </p3>
                        </li>
                    </ol>
                </div>

    <div class="row">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form name="about_us" id="add_about_us" action="#" method="post">
                        <div class="mb-3">
                            <textarea name="about_text" id="editor" class="form-control"></textarea>
                        </div>
                        <script>
                            ClassicEditor
                                .create(document.querySelector('#editor'), {
                                    toolbar: {
                                        items: [
                                            'heading', '|',
                                            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                                            'undo', 'redo'
                                        ]
                                    }
                                })
                                .then(editor => {
                                    console.log('Editor is ready', editor);
                                })
                                .catch(error => {
                                    console.error('Error initializing editor', error);
                                });
                        </script>
                        <br>
                        <button type="submit" class="btn btn-outline-success" name="add_about">
                            <i class="fas fa-save"></i> Save
                        </button>
                    </form>
                </div>
            </div>

            <?php
            if (isset($_POST['add_about'])) {
                require_once('db.php');
                $text = $_POST['about_text'];
                $textr = str_replace("'", "''", "$text");
                $sql = "INSERT INTO about_us (about_text) VALUES ('$textr')";
                $exe = mysqli_query($connection, $sql);

                if (!$exe) {
                    echo '<div class="alert alert-danger mt-3" role="alert">Error: ' . mysqli_error($connection) . '</div>';
                } else {
                    echo '<script>alert("Success");</script>';
                    echo '<div class="alert alert-success mt-3" role="alert">Data inserted successfully!</div>';
                }

                mysqli_close($connection);
            }
            ?>
        </div>
    </div>
</main>
<!-- End Main Content -->

<?php
require_once('footer.php');
?>