<form action="update.php" method="POST" class="update-form">
    <div class="form-group">
        <label for="email">Email: </label>
        <input type="email" id="email" name="email" class="email" value="<?php echo isset($row['email']) ? htmlspecialchars($row['email']) : ''; ?>" required>
    </div>

    <div class="form-group">
        <label for="cname">Complete Name: </label>
        <input type="text" id="cname" name="cname" class="cname" value="<?php echo isset($row['cname']) ? htmlspecialchars($row['cname']) : ''; ?>" required>
    </div>

    <div class="form-group">
        <label for="mess">Message: </label>
        <textarea id="mess" name="mess" class="mess" required><?php echo isset($row['message']) ? htmlspecialchars($row['message']) : ''; ?></textarea>
    </div>

    <div class="form-group">
        <input type="hidden" name="id" value="<?php echo isset($row['id']) ? htmlspecialchars($row['id']) : ''; ?>">
        <input type="submit" name="update" value="UPDATE" class="update-btn">
    </div>
</form>

<style>
.update-form {
    max-width: 500px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input[type="email"],
.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}

.form-group textarea {
    height: 100px;
    resize: vertical;
}

.update-btn {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.update-btn:hover {
    background-color: #45a049;
}
</style> 