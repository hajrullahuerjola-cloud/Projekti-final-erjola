
<?php

$id = "";
$opr = "";
$msg = "";

if (isset($_GET['opr'])) {
    $opr = $_GET['opr'];
}

if (isset($_GET['rs_id'])) {
    $id = (int)$_GET['rs_id'];
}


// ------------------ INSERT DATA ------------------

if (isset($_POST['btn_sub'])) {

    $faculties_name = $_POST['fnametxt'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "INSERT INTO facuties_tbl (faculties_name, note)
         VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $faculties_name, $note);

    if ($stmt->execute()) {
        $_SESSION['flash_notice'] = "Regjistrimi u shtua me sukses.";
        $msg = "";
    } else {
        $msg = "Insert Error: " . $stmt->error;
    }

    $stmt->close();
}


// ------------------ UPDATE DATA ------------------

if (isset($_POST['btn_upd'])) {

    $fac_name = $_POST['fnametxt'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "UPDATE facuties_tbl SET
            faculties_name = ?,
            note = ?
         WHERE faculties_id = ?"
    );

    $stmt->bind_param("ssi", $fac_name, $note, $id);

    if ($stmt->execute()) {
        $msg = "Record Updated Successfully... !";
    } else {
        $msg = "Update Failed... " . $stmt->error;
    }

    $stmt->close();
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<link rel="stylesheet" type="text/css" href="css/style_entry.css?v=20261229" />

</head>

<body>

<?php

if ($msg != "") {
    echo "<div style='background-color: white; padding: 20px; border: 1px solid black; margin-bottom: 25px;'>";
    echo "<span class='p_font'>" . htmlspecialchars($msg) . "</span>";
    echo "</div>";
}


// ------------------ UPDATE FORM ------------------

if ($opr == "upd") {

    $stmt = $conn->prepare(
        "SELECT * FROM facuties_tbl WHERE faculties_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $rs_upd = $result->fetch_assoc();

    $stmt->close();

    if (!$rs_upd) {
        die("Faculty record not found!");
    }

?>

<div class="panel panel-default">

    <div class="panel-heading">
        <h1>
            <span class="glyphicon glyphicon-hdd"></span>
            Faculties Update Form
        </h1>
    </div>

    <div class="panel-body">

        <div class="container">
            <p style="text-align:center;">
                Here, you'll update the faculties detail to record into database.
            </p>
        </div>

        <div class="container_form">

            <form method="post">

                <div class="faculty_pos">

                    <input type="text"
                           style="width: 250px;"
                           class="form-control"
                           name="fnametxt"
                           value="<?php echo htmlspecialchars($rs_upd['faculties_name']); ?>"
                           required />

                    <br>

                    <textarea name="notetxt"
                              class="form-control"
                              cols="18"
                              rows="4"><?php echo htmlspecialchars($rs_upd['note']); ?></textarea>

                    <br><br>

                    <input type="submit"
                           name="btn_upd"
                           class="btn btn-primary btn-large"
                           value="Register" />

                    &nbsp;&nbsp;&nbsp;

                    <input type="reset"
                           class="btn btn-primary btn-large"
                           value="Cancel" />

                </div>

            </form>

        </div>

    </div>

</div>

<?php

}


// ------------------ INSERT FORM ------------------

else {

?>

<div class="panel panel-default">

    <div class="panel-heading">
        <h1>
            <span class="glyphicon glyphicon-hdd"></span>
            Faculties Entry Form
        </h1>
    </div>

    <div class="panel-body">

        <div class="container">
            <p style="text-align:center;">
                Here, you'll add new facultie's detail to record into database.
            </p>
        </div>

        <div class="container_form">

            <form method="post">

                <div class="faculty_pos">

                    <input type="text"
                           style="width: 250px;"
                           class="form-control"
                           name="fnametxt"
                           placeholder="Faculties name"
                           required />

                    <br>

                    <textarea name="notetxt"
                              class="form-control"
                              cols="18"
                              placeholder="Add notes.."
                              rows="4"></textarea>

                    <br><br>

                    <input type="submit"
                           name="btn_sub"
                           class="btn btn-primary btn-large"
                           value="Register" />

                    &nbsp;&nbsp;&nbsp;

                    <input type="reset"
                           class="btn btn-primary btn-large"
                           value="Cancel" />

                </div>

            </form>

        </div>

    </div>

</div>

<?php
}

?>

</body>
</html>
