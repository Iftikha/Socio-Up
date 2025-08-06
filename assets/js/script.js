let errModal = document.getElementById('errModal');
let errModalCloseBtn = document.getElementById('errModalCloseBtn');

errModalCloseBtn.addEventListener('click', ()=>{
    errModal.classList.toggle('hidden');
})

// function toggleLike() {
//             const likeIcon = document.getElementById('like-icon');
//             const likesCountElement = document.getElementById('likes-count');
            
//             if (!isLiked) {
//                 likeIcon.style.fill = '#ed4956';
//                 likeIcon.style.stroke = '#ed4956';
//                 likesCount++;
//                 isLiked = true;
//             } else {
//                 likeIcon.style.fill = 'none';
//                 likeIcon.style.stroke = 'currentColor';
//                 likesCount--;
//                 isLiked = false;
//             }
            
//             likesCountElement.textContent = likesCount.toLocaleString() + ' likes';
//         }

        