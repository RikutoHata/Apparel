document.addEventListener('DOMContentLoaded', function() {

    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.content');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {

            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));

            this.classList.add('active');

            const target = this.dataset.tab;
            document.getElementById(target).classList.add('active');
        });
    });

});


function toggleFilter() {
    const filter=document.getElementById('filterArea');
    filter.classList.toggle('active');
}

document.addEventListener("DOMContentLoaded", () =>{
    const favBtns=document.querySelectorAll(".favorite-btn");
     
    favBtns.forEach(btn =>{
        btn.addEventListener("click" , async() =>{
            if(btn.disabled)return;
            btn.disabled = true;
            
            const productId = btn.dataset.id; 
            const isFavorite = btn.classList.contains("fav_on");
            const url = `/favorite/${productId}`;
            const method = isFavorite ?  "DELETE" : "POST";


            try{
                const response = await fetch(url, {
                    method,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json",
                    },
                    
                });
                if(response.ok) {
                    btn.classList.toggle("fav_on");
                    btn.classList.toggle("fav_off");
                }else{
                    console.error("お気に入り処理に失敗しました。");
                }
            }catch(error){
                console.error("通信エラー:", error);
            }finally{
                btn.disabled = false;
            }
        })
    })
})