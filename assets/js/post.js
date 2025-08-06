function toggleLikeSimple(postIndex) {
  let likeIcon = document.getElementsByClassName('like-icon')[postIndex];
  let likesCountElement = document.getElementsByClassName('like-count')[postIndex];
  
  let currentLiked = likeIcon.getAttribute('data-liked') === 'true';
  let likesCount = parseInt(likesCountElement.innerHTML);
  
  if (currentLiked) {
    likeIcon.style.fill = "none";
    likeIcon.style.stroke = "currentColor";
    likeIcon.setAttribute('data-liked', 'false');
    likesCount--;
  } else {
    likeIcon.style.fill = "#b061f1";
    likeIcon.style.stroke = "#b061f1";
    likeIcon.setAttribute('data-liked', 'true');
    likesCount++;
  }
  
  likesCountElement.textContent = likesCount.toLocaleString();
}

function toggleSaveSimple(postIndex) {
  let saveIcon = document.getElementsByClassName('save-icon')[postIndex];
  
  let saveCountElement = document.getElementsByClassName('save-count')[postIndex];
  
  let currentSaved = saveIcon.getAttribute('data-liked') === 'true';
  let saveCount = parseInt(saveCountElement.innerHTML);
  
  if (currentSaved) {
    saveIcon.style.fill = "none";
    saveIcon.style.stroke = "currentColor";
    saveIcon.setAttribute('data-saved', 'false');
    saveCount--
  } else {
    saveIcon.style.fill = "#b061f1";
    saveIcon.style.stroke = "#b061f1";
    saveCount++
    saveIcon.setAttribute('data-saved', 'true');
  }

  saveCountElement.textContent = saveCount.toLocaleString();


}
