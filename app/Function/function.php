<?php
// mở composer.json
//thêm vào đọa "autoload" chuỗi sau:
// "files" : ["app/function/function.php" ]
// chay cmd: composer dumpa

  //fontend
	include('F_question_editor.php');
	include('FF_nav_multi_level.php');

//backend
	//hien thi danh sach danh muc
	include('F_checkbox_cat_multi_level.php');
	include('change_title_to_url.php');
	include('F_tinymce.php');
    include('F_input.php');

	//danh muc
	include('F_cat_multi_level.php');
	// select danh sach danh mục da cap: them moi danh muc
	include('F_select_cat_multi_level.php');
	//menu multi nevel
	include('F_menu_multi_level.php');
	include('F_nav_multi_level.php');


	//list multi nevel
	include('F_list_multi_level.php');
	//them moi select list
	include('F_select_list_muli_level.php');
	//sua menu: select list menu cha
	include('F_select_list_muli_level_edit.php');

	//them moi menu: select menu cha
	include('F_select_menu_muli_level.php');
	include('F_select_nav_muli_level.php');


	//them moi meta choose: select, radio,checkbox trong post
	include('F_choose_list_post.php');
	//them moi meta choose: select, radio,checkbox trong theme
	include('F_choose_list_theme.php');
