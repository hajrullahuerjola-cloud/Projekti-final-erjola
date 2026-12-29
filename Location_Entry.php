
<?php

$id = 0;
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

    $loca_name = $_POST['locationtxt'];
    $description = $_POST['descriptxt'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "INSERT INTO location_tb (l_name, description, note)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $loca_name, $description, $note);

    if ($stmt->execute()) {
        $_SESSION['flash_notice'] = "Regjistrimi u shtua me sukses.";
        $msg = "";
    } else {
        $msg = "Insert Failed: " . $stmt->error;
    }

    $stmt->close();
}


// ------------------ UPDATE DATA ------------------

if (isset($_POST['btn_upd'])) {

    $loca_name = $_POST['locationtxt'];
    $description = $_POST['descriptxt'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "UPDATE location_tb SET
            l_name = ?,
            description = ?,
            note = ?
         WHERE loca_id = ?"
    );

    $stmt->bind_param(
        "sssi",
        $loca_name,
        $description,
        $note,
        $id
    );

    if ($stmt->execute()) {
        $msg = "Record Updated Successfully... !";
    } else {
        $msg = "Update Failed: " . $stmt->error;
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
        "SELECT * FROM location_tb WHERE loca_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $rs_upd = $result->fetch_assoc();

    $stmt->close();

    if (!$rs_upd) {
        die("Location record not found!");
    }

?>

<div class="panel panel-default">

    <div class="panel-heading">

        <h1>
            <span class="glyphicon glyphicon-globe"></span>
            Location's Update Form
        </h1>

    </div>

    <div class="panel-body">

        <div class="container">

            <p style="text-align:center;">
                Here, you'll update your location's records into database.
            </p>

        </div>

        <form method="post">

            <div class="teacher_note_pos">

                <input type="text"
                       class="form-control"
                       name="locationtxt"
                       id="textbox"
                       value="<?php echo htmlspecialchars($rs_upd['l_name']); ?>"
                       required />

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="descriptxt"
                          class="form-control"
                          cols="23"
                          rows="4"><?php echo htmlspecialchars($rs_upd['description']); ?></textarea>

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="notetxt"
                          class="form-control"
                          cols="23"
                          rows="4"><?php echo htmlspecialchars($rs_upd['note']); ?></textarea>

            </div>

            <br><br>

            <div>

                <input type="submit"
                       class="btn btn-primary btn-large"
                       name="btn_upd"
                       value="Update"
                       id="button-in" />

                <input type="reset"
                       style="margin-left: 9px;"
                       class="btn btn-primary btn-large"
                       value="Cancel"
                       id="button-in" />

            </div>

        </form>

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
            <span class="glyphicon glyphicon-globe"></span>
            Location's Entry Form
        </h1>

    </div>

    <div class="panel-body">

        <div class="container">

            <p style="text-align:center;">
                Here, you'll add your location's records into database.
            </p>

        </div>

        <form method="post">

            <div class="teacher_note_pos">

                <input class="form-control"
                       type="text"
                       name="locationtxt"
                       id="textbox"
                       placeholder="Location name"
                       required />

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="descriptxt"
                          class="form-control"
                          cols="23"
                          rows="4"
                          placeholder="Add description.."></textarea>

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="notetxt"
                          class="form-control"
                          cols="23"
                          rows="4"
                          placeholder="Add note.."></textarea>

            </div>

            <br><br>

            <div>

                <input type="submit"
                       class="btn btn-primary btn-large"
                       name="btn_sub"
                       value="Add Now"
                       id="button-in" />

                <input type="reset"
                       style="margin-left: 9px;"
                       class="btn btn-primary btn-large"
                       value="Cancel"
                       id="button-in" />

            </div>

        </form>

    </div>

</div>

<?php
}

?>

</body>
</html>
