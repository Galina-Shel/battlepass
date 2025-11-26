<form id="my-form" method="post" enctype="multipart/form-data" action="/battlepass/php/admin/add_task.php" >
    <input type="text" name="name_task" placeholder="Название">
    <input type="text" name="text_task" placeholder="Формулировка">
    <input type="file" name="img_task" placeholder="Иконка задания">
    <select category name="category_task">
        <option category value="event">Текущие</option>
        <option category value="daily">Ежедневные</option>
        <option category value="weekly">Еженедельные</option> 
    </select>
    <input type="date" name="date_end_task" value="2025-12-31">
    <input type="text" name="points_task" placeholder="Баллы">
    <button type="submit">Отправить</button>
</form>
