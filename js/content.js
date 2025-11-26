function linkcontent(url, id, btnInitializer) {
   document.getElementById("content").innerHTML = "";
   fetch(url)
   .then(response => {
      if (!response.ok) throw new Error("Network error: " + response.status);
      return response.text();
   })
   .then(html => {
      document.getElementById(id).innerHTML = html;
      if (typeof btnInitializer === "function") btnInitializer();
   })
   .catch(err => {
      document.getElementById(id).innerHTML = "<b style='color:red'>Ошибка загрузки: " + err.message + "</b>";
   });
}