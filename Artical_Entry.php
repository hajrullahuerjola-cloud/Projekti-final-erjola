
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

    $lid = (int)$_POST['sudenttxt'];
    $title = $_POST['locationtxt'];
    $content = $_POST['descriptxt'];
    $status = $_POST['genderrdo'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "INSERT INTO article_tbl (loca_id, title, content, status, note)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("issss", $lid, $title, $content, $status, $note);

    if ($stmt->execute()) {
        $_SESSION['flash_notice'] = "Regjistrimi u shtua me sukses.";
        $msg = "";
    } else {
        $msg = "Insert Failed... " . $stmt->error;
    }

    $stmt->close();
}


// ------------------ UPDATE DATA ------------------

if (isset($_POST['btn_upd'])) {

    $loca_id = (int)$_POST['sudenttxt'];
    $title = $_POST['locationtxt'];
    $content = $_POST['descriptxt'];
    $status = $_POST['genderrdo'];
    $note = $_POST['notetxt'];

    $stmt = $conn->prepare(
        "UPDATE article_tbl SET
            loca_id = ?,
            title = ?,
            content = ?,
            status = ?,
            note = ?
         WHERE a_id = ?"
    );

    $stmt->bind_param(
        "issssi",
        $loca_id,
        $title,
        $content,
        $status,
        $note,
        $id
    );

    if ($stmt->execute()) {
        $msg = "Record Updated Successfully... !";
    } else {
        $msg = "Updated Failed... " . $stmt->error;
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
        "SELECT * FROM article_tbl WHERE a_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result_upd = $stmt->get_result();
    $rs_upd = $result_upd->fetch_assoc();

    $stmt->close();

    if (!$rs_upd) {
        die("Article record not found!");
    }

?>

<div class="panel panel-default">

    <div class="panel-heading">
        <h1>
            <span class="glyphicon glyphicon-align-justify"></span>
            Artical's Update Form
        </h1>
    </div>

    <div class="panel-body">

        <div class="container">
            <p style="text-align:center;">
                Here, you'll update your artical's records into database.
            </p>
        </div>

        <form method="post">

            <div class="teacher_bday_box" style="margin-left: 0px;">

                <div class="select_style">

                    <select name="sudenttxt" style="width: 200px;" required>

                        <option value="">Choose location</option>

                        <?php

                        $location = $conn->query("SELECT * FROM location_tb");

                        while ($row = $location->fetch_assoc()) {

                            $iselect = ($row['loca_id'] == $rs_upd['loca_id'])
                                ? "selected"
                                : "";

                        ?>

                            <option value="<?php echo htmlspecialchars($row['loca_id']); ?>"
                                <?php echo $iselect; ?>>

                                <?php echo htmlspecialchars($row['l_name']); ?>

                            </option>

                        <?php
                        }
                        ?>

                    </select>

                </div>

            </div>

            <br><br>

            <div class="teacher_note_pos">

                <input type="text"
                       class="form-control"
                       name="locationtxt"
                       id="textbox"
                       value="<?php echo htmlspecialchars($rs_upd['title']); ?>"
                       required />

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="descriptxt"
                          class="form-control"
                          cols="82"
                          rows="7"><?php echo htmlspecialchars($rs_upd['content']); ?></textarea>

            </div>

            <br>

            <div class="teacher_radio_pos" style="margin-left: 0px;">

                <input type="radio"
                       name="genderrdo"
                       value="Public"
                       <?php if ($rs_upd['status'] == "Public") echo "checked"; ?> />

                <span class="p_font">&nbsp;Public</span>

                <input type="radio"
                       name="genderrdo"
                       value="Private"
                       <?php if ($rs_upd['status'] == "Private") echo "checked"; ?> />

                <span class="p_font">&nbsp;Private</span>

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="notetxt"
                          class="form-control"
                          cols="23"
                          rows="3"><?php echo htmlspecialchars($rs_upd['note']); ?></textarea>

            </div>

            <br><br>

            <div>

                <input type="submit"
                       name="btn_upd"
                       class="btn btn-primary btn-large"
                       value="Update"
                       id="button-in" />

                <input type="reset"
                       value="Cancel"
                       style="margin-left: 9px;"
                       class="btn btn-primary btn-large"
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
            <span class="glyphicon glyphicon-align-justify"></span>
            Artical's Entry Form
        </h1>

    </div>

    <div class="panel-body">

        <div class="container">

            <p style="text-align:center;">
                Here, you'll add your artical's records into database.
            </p>

        </div>

        <form method="post">

            <div class="teacher_bday_box" style="margin-left: 0px;">

                <div class="select_style">

                    <select name="sudenttxt" style="width: 200px;" required>

                        <option value="">Choose location</option>

                        <?php

                        $location = $conn->query("SELECT * FROM location_tb");

                        while ($row = $location->fetch_assoc()) {

                        ?>

                            <option value="<?php echo htmlspecialchars($row['loca_id']); ?>">

                                <?php echo htmlspecialchars($row['l_name']); ?>

                            </option>

                        <?php
                        }
                        ?>

                    </select>

                </div>

            </div>

            <br><br>

            <div class="teacher_note_pos">

                <input type="text"
                       class="form-control"
                       name="locationtxt"
                       id="textbox"
                       placeholder="Title"
                       required />

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="descriptxt"
                          class="form-control"
                          cols="82"
                          rows="7"
                          placeholder="Add content.."></textarea>

            </div>

            <br>

            <div class="teacher_radio_pos" style="margin-left: 0px;">

                <input type="radio"
                       name="genderrdo"
                       value="Public"
                       checked="checked" />

                <span class="p_font">&nbsp;Public</span>

                <input type="radio"
                       name="genderrdo"
                       value="Private" />

                <span class="p_font">&nbsp;Private</span>

            </div>

            <br>

            <div class="text_box_pos">

                <textarea name="notetxt"
                          class="form-control"
                          cols="23"
                          rows="3"></textarea>

            </div>

            <br><br>

            <div>

                <input type="submit"
                       name="btn_sub"
                       class="btn btn-primary btn-large"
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
