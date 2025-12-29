function move_url(url){
    location.href = url;
}

$("#cate_mn1").on("change", function (){
    const m_link = $(this).val();
    if(m_link){
        location.href = m_link;
    }
})
$("#cate_mn2").on("change", function (){
    const m_link = $(this).val();
    if(m_link){
        location.href = m_link;
    }
})

$("#lang_site").on("change", function (){
    const url = $(this).val();
    location.href = url;
});

$(document).ready(function(){
 $(".navbar-toggler").click(function(){
  
   $(".navbar-toggler").toggleClass("m_close");
 });
});