import './bootstrap';
// resources/js/app.js
import './adminActions.js';
function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            
            // Ẩn tất cả nội dung tab
            tabcontent = document.getElementsByClassName("tab-pane");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove('active');
            }
            
            // Xóa class 'active' khỏi tất cả menu links (nav-link)
            tablinks = document.getElementsByClassName("nav-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove('active');
            }
            
            // Hiển thị tab hiện tại và thêm class 'active' cho link
            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
window.openTab =openTab;
import { handleAssetDelete ,handleUpdate} from './adminActions'; 
window.handleAssetDelete = handleAssetDelete;
window.handleUpdate = handleUpdate;