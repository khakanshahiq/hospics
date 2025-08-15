<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Chat App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="{{ asset('backend/assets/css/chat.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.css" integrity="sha512-0Nyh7Nf4sn+T48aTb6VFkhJe0FzzcOlqqZMahy/rhZ8Ii5Q9ZXG/1CbunUuEbfgxqsQfWXjnErKZosDSHVKQhQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        .chat-message-right .bg-primary {
    background-color: #007bff;
    color: #fff;
}

.chat-message-left .bg-light {
    background-color: #f1f1f1;
    color: #000;
}
.group-messages {
    max-height: 400px; /* Adjust as needed */
    overflow-y: auto;
    padding-right: 15px; /* Ensure padding so content doesn't hide behind the scrollbar */
}
.group-message-right-ul{
margin-left:100px;
text-decoration: none;

}
        </style> 
    
</head>
<body>
    <main class="content">
  
        <div class="container p-0">
            <button class="float-right btn btn-secondary logout-button">Logout</button>
            <h1 class="h3 mb-3">Messages</h1>
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-lg-5 col-xl-3 border-right">
                        <div class="px-4 d-none d-md-block">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <input type="text" class="form-control my-3" id="searchUser" placeholder="Search...">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="ml-3">
                            <button id="all-users" class="btn btn-primary font-monospace">Add Friend</button>
                            <button id="friends" class="btn btn-secondary">All Friends</button>
                           
                               
                                <button type="button" id="add_group" class="btn btn-success mt-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    create group
                                  </button>
                                  
                                  <!-- Modal -->
                                  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                      <div class="modal-content">
                                        <div class="modal-header">
                                          <h5 class="modal-title" id="exampleModalLabel">Add Group</h5>
                                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form id="add-group-form">
                                        <div class="modal-body">
                                            
                                                <div class="mb-3">
                                                  <label  class="form-label">Group Name</label>
                                                  <input type="text" class="form-control" id="group_name" name="group_name">
                                                 
                                                </div>
                                               
                                                <div class="mb-3 select_user">
                                                   
                                                </div>
                                               
                                              
                                        </div>
                                        <div class="modal-footer">
                                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                          
                                          <input type="submit" class="btn btn-primary" value="save">
                                        </div>
                                    </form>
                                      </div>
                                    </div>
                                  </div>
                                      
                            </div>
                            
                        </div>
                        <div id="user-list" class="list-group mt-3">
                            
                        </div>
                        

                        <hr class="d-block d-lg-none mt-1 mb-0">
                    </div>
                    <div class="col-12 col-lg-7 col-xl-9 single-message-div">
                        <h2 class="userName"></h2>
                        <hr>
                        <div class="position-relative">
                            <div class="chat-messages p-4">
                                
                                <h1 style="text-align:center;margin-top:30%; font-size:50px;">Please select a user to send a message</h1>
                            </div>
                        </div>
                        <form id="message-form" style="display:none">
                            <div class="flex-grow-0 py-3 px-4 border-top">
                                <div class="input-group">
                                    <input type="text" id="message-input" name="message-input" class="form-control" placeholder="Type your message">
                                    <input type="hidden" id="receiver_id" name="receiver_id">
                                    <input type="submit" class="btn btn-primary" value="Send">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-lg-7 col-xl-9 group-div" style="display:none;">
                        <h2 class="group-name ml-2"></h2>
                       <span class="admin-user"></span> <p class="group-members ml-2"></p>

                        <hr>
                        <div class="position-relative">
                            <div class="group-messages">
                               
                            </div>
                        </div>
                        <form id="group-message-form">
                            <div class="flex-grow-0 py-3 px-4 border-top">
                                <div class="input-group">
                                    <input type="text" id="message" name="message" class="form-control" placeholder="Type your message">
                                    <input type="hidden" id="group_id" name="group_id">
                                    
                                    <input type="submit" class="btn btn-primary" value="Send">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('backend/assets/js/chat.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/emojionearea/3.4.2/emojionearea.min.js" integrity="sha512-hkvXFLlESjeYENO4CNi69z3A1puvONQV5Uh+G4TUDayZxSLyic5Kba9hhuiNLbHqdnKNMk2PxXKm0v7KDnWkYA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            function handleLogout() {
                $.ajax({
                    headers: {
                        'Authorization': localStorage.getItem('user_token')
                    },
                    url: "http://127.0.0.1:8000/api/logout",
                    method: "GET",
                    success: function(response) {
                        if (response.success) {
                            localStorage.removeItem('user_token');
                            localStorage.removeItem('user_id');
                            window.open('/login', '_self');
                        }
                    },
                    error: function() {
                        alert('Error logging out.');
                    }
                });
            }

            function fetchAllUsers() {
    $.ajax({
        headers: {
            'Authorization': localStorage.getItem('user_token')
        },
        url: "http://127.0.0.1:8000/api/getAllUsers",
        method: "POST",
        success: function(response) {
            if (response.success) {
                displayUsers(response.users, response.cancelRequest);
            } else {
                alert('Failed to fetch users.');
            }
        },
        error: function() {
            alert('Error fetching users.');
        }
    });
    var pusher = new Pusher('41a0df8eccb73813c2e7', {
        cluster: 'ap2',
        encrypted: true
    });
    var channel = pusher.subscribe('add-friend');
    channel.bind('add-friend-event', function(data) {
      fetchAllUsers(); 
    });
    var channel = pusher.subscribe('confirm-friend');
channel.bind('confirm-friend-event', function(data) {
fetchAllUsers(); 

});
 var cancelChannel = pusher.subscribe('cancel-friend');
cancelChannel.bind('cancel-friend-event', function(data) {
 fetchAllUsers(); 
    });
    var cancelChannel = pusher.subscribe('remove-request');
cancelChannel.bind('remove-request-event', function(data) {
 fetchAllUsers(); 
    });
}
function displayUsers(users, cancelRequest) {
                let htmlData = "";
                $.each(users, function(index, user) {
                let hasCancelRequest = cancelRequest.some(function(request) {
                        return request.friend_id === user.id;
                    });
                    
                    if (user.status !== 'approved') {
                        
                        htmlData += `
                            <a href="#" class="list-group-item list-group-item-action border-0 friend-user" data-id="${user.id}" data-name="${user.name}">
                                <div class="d-flex align-items-start">
                                    <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="${user.name}" width="40" height="40">
                                    <div class="flex-grow-1 ml-3">
                                        ${user.name}
                                    </div>
                                    <div class="flex-grow-1 ml-3">`;

                        if (user.showConfirm) {
                            Pusher.logToConsole = true;
                            htmlData += `
                                <form class="confirm-friend-form">
                                    <div class="flex-grow-0 py-3 px-4">
                                        <div class="input-group">
                                            <input type="hidden" name="friend_id" value="${getFriendToConfirm(user.friends)}">
                                            <input type="submit" class="btn btn-primary" value="Confirm">
                                        </div>
                                    </div>
                                </form><form class="remove-request-receiver-form">
                                    <div class="flex-grow-0 py-3 px-4">
                                        <div class="input-group">
                                            <input type="hidden" name="friend_id" value="${remove(user.friends)}">
                                            <input type="submit" class="btn btn-danger" value="remove">
                                        </div>
                                    </div>
                                </form> `;
                        } else if (hasCancelRequest) {
                            let userCancelRequest = cancelRequest.find(function(request) {
                                return request.friend_id === user.id;
                            });

                            htmlData += `
                                <form class="cancel-request-form">
                                    <div class="flex-grow-0 py-3 px-4">
                                        <div class="input-group">
                                            <input type="hidden" name="friend_id" value="${userCancelRequest.id}">
                                            <input type="submit" class="btn btn-danger" value="Cancel Request">
                                        </div>
                                    </div>
                                </form>`;
                        } else {
                            htmlData += `
                                <form class="add-friend-form">
                                    <div class="flex-grow-0 py-3 px-4">
                                        <div class="input-group">
                                            <input type="hidden" name="friend_id" value="${user.id}">
                                            <input type="submit" class="btn btn-primary" value="Add Friend">
                                        </div>
                                    </div>
                                </form>`;
                        }

                        htmlData += `</div></div></a>`;
                    }
                });

                $('#user-list').html(htmlData);

                $('.add-friend-form').on('submit', function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize();

                    $.ajax({
                        headers: {
                            'Authorization': localStorage.getItem('user_token')
                        },
                        url: "http://127.0.0.1:8000/api/addFriend",
                        method: "POST",
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                            fetchAllUsers();
                            } else {
                                alert('Error adding friend.');
                            }
                        },
                        error: function() {
                            alert('Error adding friend.');
                        }
                    });
                });

                $('.confirm-friend-form').on('submit', function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize();
                    var friendId = $(this).find('input[name="friend_id"]').val();

                    $.ajax({
                        headers: {
                            'Authorization': localStorage.getItem('user_token')
                        },
                        url: `http://127.0.0.1:8000/api/confirm/${friendId}`,
                        method: "POST",
                        success: function(response) {
                            if (response.success) {
                                fetchAllUsers();
                            } else {
                                alert('Error confirming friend.');
                            }
                        },
                        error: function() {
                            alert('Error confirming friend.');
                        }
                    });
                });

                $('.remove-request-receiver-form').on('submit', function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize();
                    var friendId = $(this).find('input[name="friend_id"]').val();
                    alert(friendId)

                    $.ajax({
                        headers: {
                            'Authorization': localStorage.getItem('user_token')
                        },
                        url: `http://127.0.0.1:8000/api/removeReceiverRequest/${friendId}`,
                        method: "POST",
                        success: function(response) {
                            if (response.success) {
                                fetchAllUsers();
                            } else {
                                alert('Error removing request.');
                            }
                        },
                        error: function() {
                            alert('Error remove request.');
                        }
                    });
                });

                $('.cancel-request-form').on('submit', function(e) {
                    e.preventDefault();
                    var id = $(this).find('input[name="friend_id"]').val();

                    $.ajax({
                        headers: {
                            'Authorization': localStorage.getItem('user_token')
                        },
                        url: "http://127.0.0.1:8000/api/cancelRequest/" + id,
                        method: "POST",
                        success: function(response) {
                            console.log(response);
                            if (response.success) {
                                
                                fetchAllUsers();
                            } else {
                                alert('Error cancelling friend request.');
                            }
                        },
                        error: function() {
                            alert('Error cancelling friend request.');
                        }
                    });
                });
            }

            function getFriendToConfirm(friends) {
                if (Array.isArray(friends) && friends.length > 0) {
                    return friends[0].id;
                }
                return '';
            }
            function remove(friends) {
                
                if (Array.isArray(friends) && friends.length > 0) {
                    return friends[0].id;
                }
                return '';
            }
            function getFriendToCancel(friendOf) {
                if (Array.isArray(friendOf) && friendOf.length > 0) {
                    return friendOf[0].id;
                }
                return '';
            }

            $('.logout-button').on('click', handleLogout);
            $('#all-users').on('click', fetchAllUsers);
            const emojioneAreaInstance = $('#message-input').emojioneArea({
        pickerPosition: "bottom"
    });
    fetchUsers();
    
    function scrollToBottom() {
        var chatMessages = document.querySelector('.chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    $('#searchUser').on('input', function() {
        var searchText = $(this).val().trim();
       
        if (searchText.length > 0) {
            searchUsers(searchText);
        } else {
        fetchUsers();
        }
    });
    function fetchUsers() {
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/allFriends',
            method: 'GET',
            success: function(response) {
                if (response.success==true) {
                    // console.log(response.groups)
                    friendUsers(response.results,response.approvedFriends);

                    $('#friends').on('click',function(e){
                        e.preventDefault();
                        fetchUsers()

                    })
                  
                } else {
                    alert('Failed to fetch users.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while fetching users");
            }
        });
        var pusher = new Pusher('41a0df8eccb73813c2e7', {
        cluster: 'ap2',
        encrypted: true
        });
    
        var channel = pusher.subscribe('unfriend-friend');
        channel.bind('unfriend-friend-event', function(data) {
        fetchUsers(); 
        });
    }

    function searchUsers(searchText) {
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/searchUser/' + searchText,
            method: 'GET',
            success: function(response) {
                // console.log(response)
                if (response.success) {
                    friendUsers(response.users);
                } else {
                    alert('Failed to fetch search results.');
                }
                },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while searching users");
            }
        });
    }

   

    function fetchMessages(receiverId) {
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: "http://127.0.0.1:8000/api/allMessages",
            method: "POST",
            data: {
                sender_id: localStorage.getItem('user_id'),
                receiver_id: receiverId
            },
            success: function(data) {
                if (data.success) {
                    $('.chat-messages').empty();
                    $('#message-form').css('display','block')
                    $.each(data.messages, function(index, message) {
                        var messageHtml = '';
                        if (message.sender_id == receiverId) {
                            messageHtml = `
                             <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit-single-chat" data-id="${message.id}">Edit</a></li>
                            <li><a href="#" class="delete-single-chat" data-id="${message.id}">Delete</a></li>
                        </ul>
                            <div class="chat-message-left pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="${name}" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2">${new Date(message.created_at).toLocaleTimeString([], {year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</div>
                                </div>
                                <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                                    <div class="font-weight-bold mb-1">${message.sender.name}</div>
                                    <span class="message-text">${message.message}</span>
                                </div>
                            </div> 
                          
                            `;
                        } else {
                            messageHtml = `
                             <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit-single-chat" data-id="${message.id}">Edit</a></li>
                            <li><a href="#" class="delete-single-chat" data-id="${message.id}">Delete</a></li>
                        </ul>
                            <div class="chat-message-right pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle mr-1" alt="You" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2">${new Date(message.created_at).toLocaleTimeString([], {year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</div>
                                </div>
                                <div class="flex-shrink-1 bg-primary rounded py-2 px-3 mr-3">
                                    <div class="font-weight-bold mb-1">${message.sender.name}</div>
                                  <span class="message-text">  ${message.message}</span>
                                </div>
                            </div>
                                <form id="edit-message-${message.id}" style="display:none;">
                                <div>
                                    <input type="text" id="edit-message-input-${message.id}" value="${message.message}">
                                    <button class="save-edit-chat" data-id="${message.id}">Save</button>
                                </div>    
                            </form>
                            `;
                        }
                        $('.chat-messages').append(messageHtml);
                    });
                    scrollToBottom();
                } else {
                    console.log('Failed to fetch messages.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while fetching messages");
            }
        });
    }
//single user message form start
    $('#message-form').on('submit', function(e) {
        e.preventDefault();
        const emojioneAreaInput = emojioneAreaInstance[0].emojioneArea;
        const message = emojioneAreaInput.getText();

        var receiverId = $('#receiver_id').val();
        
        if (message && receiverId) {
            $.ajax({
                headers: {
                    'Authorization': localStorage.getItem('user_token')
                },
                url: 'http://127.0.0.1:8000/api/sendMessage',
                method: 'POST',
                data: {
                    receiver_id: receiverId,
                    message: message
                },
                success: function(response) {
                    if (response.success) {
                       
                        emojioneAreaInput.setText(''); 
                        scrollToBottom();
                    } else {
                        alert('Failed to send message.');
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    alert("Some error occurred while sending the message");
                }
            });
        }
    });
    //single user message form end
    //groupMessage form  start
  
    //group message from end
    function friendUsers(results, approvedFriends) {
    var htmlData = '';

    $.each(results, function(index, item) {
        if (item.type === 'friend') {
            // Check if the user is an approved friend
            let approvedFriend = Array.isArray(approvedFriends) ? approvedFriends.find(function(friend) {
                return friend.user_id === item.id || friend.friend_id === item.id;
            }) : null;

            htmlData += `
            <div class="list-group-item list-group-item-action border-0 user-container" data-id="${item.id}">
                <a href="#" class="user-link" data-id="${item.id}" data-name="${item.name}">
                    <div class="d-flex align-items-start">
                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="${item.name}" width="40" height="40">
                        <div class="flex-grow-1 ml-3">
                            <span>${item.name}</span>
                        </div>
                    </div>
                </a>`;

            // If the user is an approved friend, add the unfriend button with the friend ID
            if (approvedFriend) {
                htmlData += `
                <div class="d-flex align-items-start unfriend" data-id="${approvedFriend.id}">
                    <button class="btn btn-danger btn-sm ml-5 unfriend-button">Unfriend</button>
                </div>`;
            }

            htmlData += `</div>`;
        } else if (item.type === 'group') {
            let group = item;
            let memberNames = group.members.map(member => member.name).join(', ');
            htmlData += `
            <div class="list-group-item list-group-item-action border-0 group-container" data-id="${group.id}">
                <a href="#" class="group-link" data-id="${group.id}" data-admin="${group.user.name}" data-name="${group.group_name}" data-members="${memberNames}">
                    <div class="d-flex align-items-start">
                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="${group.group_name}" width="40" height="40">
                        <div class="flex-grow-1 ml-3">
                            <span>${group.group_name}</span>
                             ${group.unread_count ? `<span class="badge badge-danger unread-count">${group.unread_count}</span>` : ''}
                        </div>
                    </div>
                </a>
                <button class="btn btn-danger mt-3 remove-group" data-id="${group.id}">Remove Group</button>
            </div>`;
        }
    });

    $('#user-list').html(htmlData);

    // Event handlers for user links
    $('.user-link').on('click', function(e) {
        e.preventDefault();
        $('.group-div').css('display', 'none');
        $('.single-message-div').css('display', 'block');
        
        var dataId = $(this).data('id');
        var name = $(this).data('name');
        $('.userName').html(name);
        $('#receiver_id').val(dataId);
        
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/updateMessages',
            method: 'POST',
            data: {
                sender_id: dataId
            },
            success: function(response) {
                if (response.success) {
                    var userElement = $(`.user-link[data-id="${dataId}"]`);
                    userElement.find('.unread-count').remove(); 
                } else {
                    alert('Failed to update messages.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while updating messages");
            }
        });

        fetchMessages(dataId);
    });

    // Event handler for unfriend button
    $('.unfriend-button').on('click', function() {
        var friendId = $(this).closest('.user-container').data('id');
        
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/unfriend/'+friendId,
            method: 'GET',
            data: {
                friend_id: friendId
            },
            success: function(response) {
                if (response.success) {
                    $(`.user-container[data-id="${friendId}"]`).remove();
                } else {
                    alert('Failed to unfriend.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while unfriending");
            }
        });
    });

    function scrollToBottom() {
        var groupMessages = document.querySelector('.group-messages');
        groupMessages.scrollTop = groupMessages.scrollHeight;
    }
function fetchGroupMessages(group_id) {
    $.ajax({
        headers: {
            'Authorization': localStorage.getItem('user_token')
        },
        url: `http://127.0.0.1:8000/api/getGroupMessages/${group_id}`,
        type: "POST",
        data: {
            group_id: group_id
        },
        success: function(response) {
            if (response.success) {
                var messages = response.messages;
                var messagesHtml = '';
                $.each(messages, function(index, message) {
                    var messageHtml = '';
                    var messageActions = `
                        <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit" data-id="${message.id}">Edit</a></li>
                            <li><a href="#" class="delete" data-id="${message.id}">Delete</a></li>
                        </ul>
                    `;
                    if (message.user_id == localStorage.getItem('user_id')) {
                        messageHtml = `
                            ${messageActions}
                            <div class="chat-message-right pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle" alt="Sender" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2 m-3">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                </div>
                                <div class="flex-shrink-1 bg-primary rounded py-2 px-3 mr-3">
                                    <div class="font-weight-bold mb-1">${message.user.name}</div>
                                 <span class="group-message-text">   ${message.message}</span>
                                </div>
                            </div>
                                <form id="group-edit-message-${message.id}" style="display:none;">
                                <div>
                                    <input type="text" id="group-edit-message-input-${message.id}" value="${message.message}">
                                    <button class="save-group-edit-chat" data-id="${message.id}">Save</button>
                                </div>    
                            </form>
                        `;
                    } else {
                        messageHtml = `
                         ${messageActions}
                            <div class="chat-message-left pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle m-3" alt="Receiver" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2 m-3">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                </div>
                                <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                                    <div class="font-weight-bold mb-1">${message.user.name}</div>
                                    <span class="group-message-text">   ${message.message}</span>
                                </div>
                            </div>
                        `;
                    }
                    messagesHtml += messageHtml;
                });
                $('.group-messages').html(messagesHtml);
                scrollToBottom();
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            alert("Some error occurred while fetching the messages");
        }
    });
}


        $('.group-link').on('click',function(){
            

                $('.group-div').css('display','block');
                $('.single-message-div').css('display','none');
                let groupName=$(this).data('name');
                let groupMember=$(this).data('members');
                let adminUser=$(this).data('admin');
                let group_id=$(this).data('id');
                $('#group_id').val(group_id);

                $('.group-name').html(groupName)
                $('.group-members').html(groupMember)
                $('.admin-user').html(adminUser)
                $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/updateGroupMessage',
            method: 'POST',
            data: {
                group_id: group_id
            },
            success: function(response) {
                if (response.success) {
                    var userElement = $(`.group-link[data-id="${group_id}"]`);
                    userElement.find('.groupUnread-count').remove(); 
                } else {
                    alert('Failed to update messages.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while updating messages");
            }
        });

                fetchGroupMessages(group_id);


                })
        $('.unfriend button').on('click',function(e){

            e.preventDefault();
        var unfriendId = $(this).closest('.unfriend').data('id');
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url:"http://127.0.0.1:8000/api/unfriend/"+unfriendId,
            type:"GET",
            success:function(response){
                if(response.success==true){
                    fetchUsers();
                    alert('user unfriend successfull')
                }
                 }
            })
        })
    }
  

        });
    </script>
<script>
  $(document).ready(function() {
    Pusher.logToConsole = true;
    var pusher = new Pusher('41a0df8eccb73813c2e7', {
        cluster: 'ap2',
        forceTLS: true
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
        var messageHtml = '';
        if (data.message.sender_id == localStorage.getItem('user_id')) {
            messageHtml = `
             <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit-single-chat" data-id="${data.message.id}">Edit</a></li>
                            <li><a href="#" class="delete-single-chat" data-id="${data.message.id}">Delete</a></li>
                        </ul>
                <div class="chat-message-right  pb-4"  data-id="${data.message.id}">
                    <div>
                        <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle mr-1" alt="Sender" width="40" height="40">
                        <div class="text-muted small text-nowrap mt-2">${new Date(data.message.created_at).toLocaleTimeString([], {year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</div>
                    </div>
                    <div class="flex-shrink-1 bg-primary rounded py-2 px-3 mr-3">
                        <div class="font-weight-bold mb-1">${data.user.name}</div>
                       <span class="message-text"> ${data.message.message}</span>
                    </div>
                </div>
                   <form id="edit-message-${data.message.id}" style="display:none;">
                                <div>
                                    <input type="text" id="edit-message-input-${data.message.id}" value="${data.message.message}">
                                    <button class="save-edit-chat" data-id="${data.message.id}">Save</button>
                                </div>    
                </form>
            `;
        } else {
            messageHtml = `
             <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit-single-chat" data-id="${data.message.id}">Edit</a></li>
                            <li><a href="#" class="delete-single-chat" data-id="${data.message.id}">Delete</a></li>
                        </ul>
                <div class="chat-message-left pb-4"  data-id="${data.message.id}">
                    <div>
                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="Receiver" width="40" height="40">
                        <div class="text-muted small text-nowrap mt-2">${new Date(data.message.created_at).toLocaleTimeString([], {year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</div>
                    </div>
                    <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                        <div class="font-weight-bold mb-1">${data.user.name}</div>
                      <span class="message-text">  ${data.message.message}</span>
                    </div>
                </div>
                 
            `;

            // Update unread message count
            // console.log(data.message.receiver_id)
            if(data.message.receiver_id==localStorage.getItem('user_id')){
            var userId = data.message.sender_id;
            var userElement = $(`.user-link[data-id="${userId}"]`);
            var unreadCountElement = userElement.find('.unread-count');

            if (unreadCountElement.length) {
                var currentCount = parseInt(unreadCountElement.text());
                unreadCountElement.text(currentCount + 1);
            } else {
                userElement.find('.flex-grow-1').append('<span class="badge badge-danger unread-count">1</span>');
            }
        }
        }

        $('.chat-messages').append(messageHtml);
        var chatMessages = document.querySelector('.chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
//group message send form
//delete message event
var channel = pusher.subscribe('single-chat');
    channel.bind('message-deleted-event', function(data) {
        // Remove message from UI
        $('.chat-messages').find(`[data-id="${data.messageId}"]`).remove();
    });
//end delete message event

//edit single chat message event
var channel = pusher.subscribe('my-channel');
channel.bind('message-edited-event', function(data) {
    var messageId = data.message.id;
    var newMessage = data.message.message;
   

    var messageElement = $(`.chat-message-left[data-id="${messageId}"] .message-text, .chat-message-right[data-id="${messageId}"] .message-text`);
   console.log(messageElement)
    if (messageElement.length) {
        messageElement.text(newMessage);
    }
});
var user_id = localStorage.getItem('user_id');
//end single chat edit message
// Initialize Pusher for real-time updates
Pusher.logToConsole = true;
var pusher = new Pusher('41a0df8eccb73813c2e7', {
    cluster: 'ap2',
    forceTLS: true
});

var groupChannel = pusher.subscribe('group-message');

// Handle new messages
groupChannel.bind('group-message-event', function(data) {
    var group_id = $('#group_id').val();

    // Only display the message if the logged-in user is not the sender
    if (data.message.user_id != user_id) {
        if (data.message.group_id == group_id) {
            var groupDataHtml = `
            <ul style="margin-left:200px; list-style:none;">
                            <li><a href="#" class="edit" data-id="${data.message.id}">Edit</a></li>
                            <li><a href="#" class="delete" data-id="${data.message.id}">Delete</a></li>
                        </ul>
                <div class="chat-message-left pb-4" data-id="${data.message.id}">
                    <div>
                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="Receiver" width="40" height="40">
                        <div class="text-muted small text-nowrap mt-2">${new Date(data.message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                    </div>
                    <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                        <div class="font-weight-bold mb-1">${data.user.name}</div>
                        <span class="group-message-text">${data.message.message}</span>
                    </div>
                </div>`;

            $('.group-messages').append(groupDataHtml);
            scrollToBottom();
        } else {
            // Update unread message count for the group if not the currently active group
            var groupElement = $(`.group-link[data-id="${data.message.group_id}"]`);
            var unreadCountElement = groupElement.find('.groupUnread-count');

            if (unreadCountElement.length) {
                var currentCount = parseInt(unreadCountElement.text());
                unreadCountElement.text(currentCount + 1);
            } else {
                groupElement.find('.flex-grow-1').append('<span class="badge badge-danger groupUnread-count">1</span>');
            }
        }
    }
});


// Handle deleted messages group event
var channel = pusher.subscribe('single-chat');
    channel.bind('message-deleted-event', function(data) {
        // Remove message from UI
        $('.group-messages').find(`[data-id="${data.messageId}"]`).remove();
    });

//end delete message group event
//edit group chat message event
// var channel = pusher.subscribe('my-channel');
// channel.bind('message-edited-event', function(data) {
//     var messageId = data.message.id;
//     var newMessage = data.message.message;
   

//     var messageElement = $(`.chat-message-left[data-id="${messageId}"] .group-message-text, .chat-message-right[data-id="${messageId}"] .group-message-text`);
//    console.log(messageElement)
//     if (messageElement.length) {
//         messageElement.text(newMessage);
//     }
// });
var channel = pusher.subscribe('group-message-edited');
channel.bind('group-message-edited-event', function(data) {
    var messageId = data.message.id;
    var newMessage = data.message.message;
   

    var messageElement = $(`.chat-message-left[data-id="${messageId}"] .group-message-text, .chat-message-right[data-id="${messageId}"] .group-message-text`);
  
    if (messageElement.length) {
        messageElement.text(newMessage);
    }
});
var user_id = localStorage.getItem('user_id');
//end edit group chat message event

// Function to fetch group messages
function fetchGroupMessages(group_id) {
    $.ajax({
        headers: {
            'Authorization': localStorage.getItem('user_token')
        },
        url: "http://127.0.0.1:8000/api/getGroupMessages/" + group_id,
        type: "POST",
        data: {
            group_id: group_id
        },
        success: function(response) {
            if (response.success) {
                var messages = response.messages;
                var messagesHtml = '';
                $.each(messages, function(index, message) {
                    var messageHtml = '';
                    if (message.user_id == user_id) {
                        messageHtml = `
                            <ul style="margin-left:200px; list-style:none;">
                                <li><a href="#" class="edit" data-id="${message.id}">Edit</a></li>
                                <li><a href="#" class="delete" data-id="${message.id}">Delete</a></li>
                            </ul>
                            <div class="chat-message-right pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle mr-1" alt="Sender" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                </div>
                                <div class="flex-shrink-1 bg-primary rounded py-2 px-3 mr-3">
                                    <div class="font-weight-bold mb-1">${message.user.name}</div>
                                    <span class="group-message-text">${message.message}</span>
                                </div>
                            </div>
                              <form id="group-edit-message-${message.id}" style="display:none;">
                                <div>
                                    <input type="text" id="group-edit-message-input-${message.id}" value="${message.message}">
                                    <button class="save-group-edit-chat" data-id="${message.id}">Save</button>
                                </div>    
                            </form>
                            `;
                    } else {
                        messageHtml = `
                            <ul style="margin-left:200px; list-style:none;">
                                <li><a href="#" class="edit" data-id="${message.id}">Edit</a></li>
                                <li><a href="#" class="delete" data-id="${message.id}">Delete</a></li>
                            </ul>
                            <div class="chat-message-left pb-4" data-id="${message.id}">
                                <div>
                                    <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="Receiver" width="40" height="40">
                                    <div class="text-muted small text-nowrap mt-2">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                </div>
                                <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                                    <div class="font-weight-bold mb-1">${message.user.name}</div>
                                    <span class="group-message-text">${message.message}</span>
                                </div>
                            </div>`;
                    }
                    messagesHtml += messageHtml;
                });
                $('.group-messages').html(messagesHtml);
                scrollToBottom();
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            alert("Some error occurred while fetching the messages");
        }
    });
}

// Handle form submission for sending messages
var groupEmojioneAreaInstance = $('#message').emojioneArea({
    pickerPosition: "bottom",
    tonesStyle: "bullet"
});

$('#group-message-form').on('submit', function(e) {
    e.preventDefault();
    const emojioneAreaInput = groupEmojioneAreaInstance[0].emojioneArea;
    const groupMessage = emojioneAreaInput.getText();

    var groupId = $('#group_id').val();

    if (groupMessage && groupId) {
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/sendGroupMessage',
            method: 'POST',
            data: {
                group_id: groupId,
                message: groupMessage
            },
            success: function(response) {
                if (response.success) {
                    emojioneAreaInput.setText(''); 
                    scrollToBottom();
                    fetchGroupMessages(groupId); 
                } else {
                    alert('Failed to send message.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while sending the message");
            }
        });
    }
});

// Function to scroll to the bottom of the chat
function scrollToBottom() {
    $('.group-messages').animate({
        scrollTop: $('.group-messages')[0].scrollHeight
    }, 1000);
}

// Fetch messages on page load
var initialGroupId = $('#group_id').val();
if (initialGroupId) {
    fetchGroupMessages(initialGroupId);
}



});

    </script>

<script>

    $(document).ready(function(){
    // Fetch all users for the group creation form
    $('#add_group').on('click', function(e){
        e.preventDefault();
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: "http://127.0.0.1:8000/api/allUsers",
            type: "GET",
            success: function(response){
                if(response.success){
                    let userData = '<select name="participants[]" class="form-select" multiple aria-label="multiple select example">';
                    userData += '<option selected disabled>Add Participant</option>';

                    $.each(response.allUsers, function(index, user){
                        userData += `<option value="${user.id}">${user.name}</option>`;
                    });

                    userData += '</select>';
                    $('.select_user').html(userData);
                }
            },
            error: function(xhr, status, error){
                console.error("Error fetching users: ", error);
            }
        });
    });

    // Handle group creation form submission
    $('#add-group-form').on('submit', function(e){
        e.preventDefault();
        
        let formData = $(this).serialize();
        
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: "http://127.0.0.1:8000/api/createGroup",
            type: "POST",
            data: formData,
            success: function(response){
                if (response.success) {
                    $('#add-group-form')[0].reset();
                    $('#exampleModal').modal('hide');
                }
            }
        });
    });

    // Reset form when modal is hidden
    $('#exampleModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });

    // Remove group
    $('#user-list').on('click', '.remove-group', function(e){
        e.preventDefault();
        let group_id = $(this).data('id');
        
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: "http://127.0.0.1:8000/api/removeGroup/" + group_id,
            type: "POST",
            success: function(response){
                if(response.success){
                    alert('Group deleted');
                    $(`div[data-id="${group_id}"]`).remove();
                }
            }
        });
    });

    // Initialize Pusher
    Pusher.logToConsole = true;
    var pusher = new Pusher('41a0df8eccb73813c2e7', {
        cluster: 'ap2',
        forceTLS: true
    });

    // Handle real-time group creation
  var channel = pusher.subscribe('group-create');
channel.bind('App\\Events\\GroupCreated', function(data) {
    let user_id = localStorage.getItem('user_id');
    
    // Check if the logged-in user is a participant of the new group
    if (data.participants.some(participant => participant.id === parseInt(user_id)) || user_id == data.group.created_by) {
        let newGroup = data.group;

        // Prepare group HTML with creator's name
        let groupHtml = `
            <div data-id="${newGroup.id}" class="list-group-item list-group-item-action border-0 group-container">
                <a href="#" class="group-link" data-id="${newGroup.id}" data-name="${newGroup.group_name}" data-members="${data.participants.map(p => p.name).join(', ')}" data-admin="${data.creatorName}">
                    <div class="d-flex align-items-start">
                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="${newGroup.group_name}" width="40" height="40">
                        <div class="flex-grow-1 ml-3">
                            <span>${newGroup.group_name}</span>
                        </div>
                    </div>
                </a>
                <button class="btn btn-danger mt-3 remove-group" data-id="${newGroup.id}">Remove Group</button>
            </div>
        `;

        // Append group HTML to user list
        $('#user-list').prepend(groupHtml);
    }
});


    // Fetch and display group messages when a group is clicked
    $('#user-list').on('click', '.group-link', function(e){
        e.preventDefault();

        $('.group-div').css('display', 'block');
        $('.single-message-div').css('display', 'none');
        let groupName = $(this).data('name');
        let groupMember = $(this).data('members');
        let adminUser = $(this).data('admin');
        
        let group_id = $(this).data('id');
        $('#group_id').val(group_id);

        $('.group-name').html(groupName);
        $('.group-members').html(groupMember);
        $('.admin-user').html(adminUser);

        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: 'http://127.0.0.1:8000/api/updateGroupMessage',
            method: 'POST',
            data: {
                group_id: group_id
            },
            success: function(response) {
                if (response.success) {
                    var userElement = $(`.group-link[data-id="${group_id}"]`);
                    userElement.find('.groupUnread-count').remove(); 
                } else {
                    alert('Failed to update messages.');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                alert("Some error occurred while updating messages");
            }
        });

        fetchGroupMessages(group_id);
    });

    // Fetch group messages
    function fetchGroupMessages(group_id) {
        $.ajax({
            headers: {
                'Authorization': localStorage.getItem('user_token')
            },
            url: `http://127.0.0.1:8000/api/getGroupMessages/${group_id}`,
            type: "POST",
            data: {
                group_id: group_id
            },
            success: function(response) {
                if (response.success) {
                    var messages = response.messages;
                    var messagesHtml = '';
                    $.each(messages, function(index, message) {
                        var messageHtml = '';
                        var messageActions = `
                            <ul style="margin-left:200px; list-style:none;">
                                <li><a href="#" class="edit" data-id="${message.id}">Edit</a></li>
                                <li><a href="#" class="delete" data-id="${message.id}">Delete</a></li>
                            </ul>
                        `;
                        if (message.user_id == localStorage.getItem('user_id')) {
                            messageHtml = `
                                ${messageActions}
                                <div class="chat-message-right pb-4" data-id="${message.id}">
                                    <div>
                                        <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle" alt="Sender" width="40" height="40">
                                        <div class="text-muted small text-nowrap mt-2 m-3">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                    </div>
                                    <div class="flex-shrink-1 bg-primary rounded py-2 px-3 mr-3">
                                        <div class="font-weight-bold mb-1">${message.user.name}</div>
                                        <span class="group-message-text">${message.message}</span>
                                    </div>
                                </div>
                                <form id="group-edit-message-${message.id}" style="display:none;">
                                    <div>
                                        <input type="text" id="group-edit-message-input-${message.id}" value="${message.message}">
                                        <button class="save-group-edit-chat" data-id="${message.id}">Save</button>
                                    </div>    
                                </form>
                            `;
                        } else {
                            messageHtml = `
                                ${messageActions}
                                <div class="chat-message-left pb-4" data-id="${message.id}">
                                    <div>
                                        <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle m-3" alt="Receiver" width="40" height="40">
                                        <div class="text-muted small text-nowrap mt-2 m-3">${new Date(message.created_at).toLocaleTimeString([], { year: 'numeric', month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</div>
                                    </div>
                                    <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                                        <div class="font-weight-bold mb-1">${message.user.name}</div>
                                        <span class="group-message-text">${message.message}</span>
                                    </div>
                                </div>
                            `;
                        }
                       

                        messagesHtml += messageHtml;
                    });
                    $('.group-messages').html(messagesHtml);
                    scrollToBottom();
                } else {
                    console.log('Failed to fetch group messages.');
                }
            },
            error: function(xhr, status, error){
                console.error("Error fetching group messages: ", error);
            }
        });
    }

    // Scroll to the bottom of the messages container
    function scrollToBottom() {
        var container = $('.group-messages');
        container.scrollTop(container[0].scrollHeight);
    }

    // Handle real-time message deletion
    var singleChatChannel = pusher.subscribe('single-chat');
    singleChatChannel.bind('message-deleted-event', function(data) {
        // Remove message from UI
        $('#user-list').find(`[data-id="${data.messageId}"]`).remove();
    });

    // Real-time new messages
    var messageChannel = pusher.subscribe('group-message');
    messageChannel.bind('App\\Events\\GroupMessageSent', function(data) {
        let group_id = $('#group_id').val();
        if (data.message.group_id == group_id) {
            fetchGroupMessages(group_id);
        }
    });
});


</script>
<script>
$(document).on('click', '.edit', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    // alert(messageId)
    $('#group-edit-message-' + messageId).toggle();
});
$(document).on('click', '.save-group-edit-chat', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    var newMessage = $('#group-edit-message-input-' + messageId).val();

    $.ajax({
    headers: {
        'Authorization': localStorage.getItem('user_token')
    },
    url: 'http://127.0.0.1:8000/api/editGroupMessage',
    method: 'POST',
    data: {
        id: messageId,
        message: newMessage
    },
    success: function(response) {
        if (response.success) {
            // Update the message in the UI
            var messageElement = $(`.chat-message-left[data-id="${messageId}"] .group-message-text, .chat-message-right[data-id="${messageId}"] .group-message-text`);
            messageElement.text(newMessage);
            $('#group-edit-message-' + messageId).hide();
        } else {
            alert('Failed to edit message.');
        }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
        alert("Some error occurred while editing the message");
    }
});

});


$(document).on('click', '.delete', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    alert(messageId)

    if (!confirm('Are you sure you want to delete this message?')) {
        return; // If the user cancels, exit the function
    }

    $.ajax({
        headers: {
            'Authorization': localStorage.getItem('user_token')
        },
        url: "http://127.0.0.1:8000/api/deleteGroupMessage/"+messageId,
        method: "POST",
        data:{messageId:messageId },
        success: function(response) {
            if (response.success) {
                // Remove the message from the UI
                
                alert('Message deleted successfully.');
            } else {
                alert('Failed to delete message.');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', status, error);
            alert('Some error occurred while deleting the message.');
        }
    });
});
//delete single chat message
$(document).on('click', '.delete-single-chat', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    // alert(messageId)

    if (!confirm('Are you sure you want to delete this message?')) {
        return; // If the user cancels, exit the function
    }

    $.ajax({
        headers: {
            'Authorization': localStorage.getItem('user_token')
        },
        url: "http://127.0.0.1:8000/api/deleteSingleChatMessage/"+messageId,
        method: "POST",
        data:{messageId:messageId },
        success: function(response) {
            if (response.success) {
                // Remove the message from the UI
                
                
                alert('Message deleted successfully.');
            } else {
                alert('Failed to delete message.');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', status, error);
            alert('Some error occurred while deleting the message.');
        }
    });
    
});
// Handle click event to show the edit form
var user_id = localStorage.getItem('user_id');

// Initialize Pusher for real-time updates
// Pusher.logToConsole = true;
// var pusher = new Pusher('41a0df8eccb73813c2e7', {
//     cluster: 'ap2',
//     forceTLS: true
// });

// var channel = pusher.subscribe('chat');

// // Handle edited messages
// channel.bind('MessageEdited', function(data) {
//     var message = data.message;
//     $('#message-content-' + message.id).text(message.message);
// });

// Display edit form when "Edit" button is clicked
$(document).on('click', '.edit-single-chat', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    $('#edit-message-' + messageId).toggle();
});

// Save edited message when "Save" button is clicked
$(document).on('click', '.save-edit-chat', function(e) {
    e.preventDefault();
    var messageId = $(this).data('id');
    var newMessage = $('#edit-message-input-' + messageId).val();

    $.ajax({
    headers: {
        'Authorization': localStorage.getItem('user_token')
    },
    url: 'http://127.0.0.1:8000/api/editMessage',
    method: 'POST',
    data: {
        id: messageId,
        message: newMessage
    },
    success: function(response) {
        if (response.success) {
            // Update the message in the UI
            var messageElement = $(`.chat-message-left[data-id="${messageId}"] .message-text, .chat-message-right[data-id="${messageId}"] .message-text`);
            messageElement.text(newMessage);
            $('#edit-message-' + messageId).hide();
        } else {
            alert('Failed to edit message.');
        }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
        alert("Some error occurred while editing the message");
    }
});

});


// Function to fetch messages



//end delete single chat message
</script>

</html>
