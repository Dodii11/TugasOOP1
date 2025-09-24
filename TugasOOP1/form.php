<?php
class Form {
    public function input($type, $name, $label, $value = '', $options = []) {
        if ($type == 'radio' || $type == 'checkbox') {
            echo "<label>$label</label>";
            echo '<div class="form-group-inline">';
            foreach ($options as $opt) {
                $id = $name . '_' . strtolower($opt);
                echo "<label for='$id'>";
                echo "<input type='$type' id='$id' name='{$name}" . ($type == 'checkbox' ? "[]" : "") . "' value='$opt'> $opt";
                echo "</label>";
            }
            echo '</div>';
        } else {
            echo "<label for='$name'>$label</label>";
            if ($type == 'select') {
                echo "<select name='$name' id='$name'>";
                foreach ($options as $opt) {
                    echo "<option value='$opt'>$opt</option>";
                }
                echo "</select>";
            } elseif ($type == 'textarea') {
                echo "<textarea name='$name' id='$name'>$value</textarea>";
            } else {
                echo "<input type='$type' name='$name' id='$name' value='$value'>";
            }
        }
    }
}
?>