<!DOCTYPE html>
<html>
<body>
    <h2>import data moka</h2>
    <form action="{{ url('/importdt') }}" method="POST">
        @csrf
        <label for="mulaitgl">mulai tanggal :</label><br>
        <input type="datetime-local" id="mulaitgl" name="mulaitgl"><br><br>
        <label for="sampaitgl">sampai tanggal:</label><br>
        <input type="datetime-local" id="sampaitgl" name="sampaitgl"><br><br>
        <button type="submit" value="Submit">cari</button>
    </form>
    <p>If you click the "Submit" button, the form-data will be sent to a page called "/action_page.php".</p>
    <p>Notice that the value of the "First name" field will not be submitted, because the input element does not have a name attribute.</p>
</body>
</html>