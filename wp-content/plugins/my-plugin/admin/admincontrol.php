<h1>Database Information</h1>
<?php

  global $wpdb, $table_prefix;
    $wp_emp = $table_prefix.'emp';
    $q ="SELECT *FROM `wp_emp`;";
    $results = $wpdb->get_results($q);
    

    ob_start()
    ?>
    <div class='wrap'>
        <div class="my-form">
            <form action="<?php echo admin_url('admin.php');    ?>">
                <input type="hidden" name="page" value="my-plugin-page">
                <input type="text" name="my_search_term" id="my-search-term">
                <input type="submit" value="submit" name="search"/>
            </form>
        </div>
    <table class ="wp-list-table widefat fixed striped table-view-list posts">
        <thead>
            <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
        </thead>
        <tbody>
            <?php
            foreach($results as $row):
            ?>
            <tr>
                <td><?php echo $row-> Id;?></td>
                <td><?php echo $row-> Name;?></td>
                <td><?php echo $row-> Email;?></td>
                <td><?php echo $row-> Phone;?></td>
            </tr>
             <?php
             endforeach;
            ?>
        </tbody>
    </table>
    </div>
    <?php
    echo ob_get_clean();

?>