<?php
class BookView
{
    var $id;
    var $title;
    var $pritce;
    var $page;

    function __construct()
    {
        echo "建構子: 建立物件時自動執行<br/>";
    }

    function __destruct()
    {
        echo "解構子: 物件被銷毀時自動執行<br/>";
    }

    function about_me()
    {
        echo "<HR>";
        echo "SID:C113181107<br/>";
        echo "Name:顏于萱<br/>";
        echo "<HR>";
        echo "W16 Ex 01";
    }

    function header()
    {
        $this->page = "<html><head><title>";
        $this->page .= "宣告類別與建立物件</title>";
        $this->page .= "</head><body>";
    }
    function content()
    { // 圖書資料
        $this->page .= "書號: " . $this->id . "<br/>";
        $this->page .= "書名: " . $this->title . "<br/>";
        $this->page .= "書價: " . $this->pritce . "<br/>";
    }

    function footer()
    {
        $this->page .= "</body></html>";
    }

    function getPage()
    {
        return $this->page;
    }

}

$page = new BookView();
$page->about_me();

$page->id = "P797";
$page->title = "ASP.NET網頁設計範例教本";
$page->pritce = 650;
$page->header();
$page->content();
$page->footer();
echo $page->getPage();
?>