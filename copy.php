if (empty($errors)) {
    $stmt = $mysqli->prepare(
      "UPDATE students SET first_name=?, last_name=?, second_name=?, username=?, phone=?, course=?, email=?, gender=?, year_of_study=? WHERE id=?"
    );
    $stmt->bind_param(
      "sssssssssi",
      $student["first_name"], $student["last_name"], $student["second_name"],
      $student["username"], $student["phone"], $student["course"], $student["email"],
      $student["gender"], $student["year_of_study"], $id
    );

    if ($stmt->execute()) {
      header("Location: admin_dashboard.php?msg=" . urlencode("Student details updated successfully."));
      exit;
    }
    $stmt->close();
    $errors["general"] = "Update failed. Try again.";
  }