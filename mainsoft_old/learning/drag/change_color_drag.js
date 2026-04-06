maximumsize = 7;

// sets the default size of the image(s)
defaultXsize = 100;
defaultYsize = 10;

// sets the minimum size of the image(s)
minimumXsize = 100;
minimumYsize = 10;

// sets the maximum size of the image(s)
maximumXsize = 100;
maximumYsize = maximumsize * 17;

// Do not edit below this line.
// ----------------------------

iBeReady =  false;
check_drag =  false;

function dragResizeImage(dragEvent,which){
	if (iBeReady){
		
		posX = eval("document."+which+".offsetLeft");
		posY = eval("document."+which+".offsetTop");
		newXsize = dragEvent.x;
		newYsize = dragEvent.y;
		
		newXsize = newXsize - posX;
		newYsize = newYsize - posY;
		if (newXsize >= maximumXsize) newXsize = maximumXsize;
		if (newYsize >= maximumYsize) newYsize = maximumYsize;
		if (newXsize <= minimumXsize) newXsize = minimumXsize;
		if (newYsize <= minimumYsize) newYsize = minimumYsize;
		eval("document."+which+".width=newXsize");
		eval("document."+which+".height=newYsize");
	}
}

function change_color(no){
	
	obj = document.getElementById('imageOne');
	set_id(no);
	
	getNo = no;
	get_no = 19*getNo;
	obj.style.top = get_no;
	obj.style.display = 'block';
}

var start_id ;
function set_id(id){
	if (start_id)
	{
		start_id = 0;
	}
	start_id = id;
}
function get_id(){
	return start_id;
}

function set_color(obj){
	startid = get_id()-1;
	get_height = Math.ceil(obj.height/20);
	for (i=startid; i<get_height+startid; i++ )
	{
		if (maximumsize > i)
		{
	
			obj_id = document.getElementById(i);
			if (obj_id.className=='staff_graph_unselected')
			{
				obj_id.className ='staff_graph_selected';
			}else{
				obj_id.className ='staff_graph_unselected';
			}
		}
	}
	obj.style.display ='none';
	obj.height = 20;
}