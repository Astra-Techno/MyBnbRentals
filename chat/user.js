// Chat System with Popup Integration
const usersList = document.querySelector(".chat-list"),
      chatHeader = document.querySelector('.chatbox'),
      incoming_id = document.querySelector('.reciver_id');

// Add popup styles to the document
const popupStyles = `
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}
.popup-content {
    background-color: white;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.popup-header {
    padding: 16px 24px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.popup-header h3 {
    margin: 0;
    font-size: 18px;
}
.close-popup {
    font-size: 24px;
    cursor: pointer;
    color: #666;
}
.popup-body {
    padding: 24px;
}
.popup-footer {
    padding: 16px 24px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
.form-group {
    margin-bottom: 16px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}
.form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}
.btn {
    padding: 5px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    margin-right:10px;
}
.btn-secondary {
    background-color: #f0f0f0;
    border: 1px solid #ddd;
}
.btn-primary {
    background-color: #3867d6;
    color: white;
    border: 1px solid #007bff;
}
textarea.form-control {
    min-height: 100px;
    resize: vertical;
}
`;

const styleElement = document.createElement('style');
styleElement.innerHTML = popupStyles;
document.head.appendChild(styleElement);

let user_role = '';

// Fetch users periodically
setInterval(async () => {
    const response = await fetch(site_url + "/get-user");
    const results = await response.json();
    
    if (response.status == 200 && results.status) {
        let data = '';
        let countTemplate = '';
        let currentUrl = window.location.href;
        
        if (currentUrl === 'http://127.0.0.1:8000/owner/chat' || currentUrl === 'http://127.0.0.1:8000/owner/chat#') {
            const dropdown = document.getElementsByClassName("skdropdown")[0];
            if (dropdown) {
                dropdown.style.display = "block";  
            }
        }
     
        user_role = results.role;
        for (let index in results.data) {
            countTemplate = ''; // Reset for each user
            if (results.data[index].unread_message > 0) {
                countTemplate = `<i class="fa fa-bell-o notification-bell" aria-hidden="true"></i> <span class="btn__badge pulse-button">${results.data[index].unread_message}</span>`;
            }
            
            var name = encodeURIComponent(results.data[index].name);
            data += `
            <a href="javascript:void(0)" class="d-flex align-items-center" onclick="chatBoxOpen('${results.data[index].id}','${results.data[index].image}','${name}')">
                <div class="flex-shrink-0">
                    <img class="img-fluid" src="${results.data[index].image}" alt="user img">
                    <span class="active"></span>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3>${results.data[index].name}</h3>
                </div>
                ${countTemplate}
            </a>`;
        }
        usersList.innerHTML = data;
    } else {
        console.log(results.msg);
    }
}, 1000);

// Chat box opening function
chatBoxOpen = async (id, image, name) => {
    name = decodeURIComponent(name);
    user_role
    let chatFeatures = `
        <div class="row">
            <div class="col-12 chat-headers">
                <div class="d-flex align-items-right" style="flex-direction: row-reverse;">
                    <button type="button" class="action-btn btn btn-primary" onclick="supportMessage('${id}')">SUPPORT</button>
                    <button type="button" class="action-btn btn btn-primary" onclick="inviteUser('${id}')">INVITE USER</button>
                    <button type="button" class="action-btn btn btn-primary" onclick="requestMoney('${id}')">REQUEST $</button>
                    <button type="button" class="action-btn btn btn-primary" onclick="sendMoney('${id}')">SEND $</button>
                </div>
            </div>
        </div>
    `;

    if (user_role == 'super-admin')
            chatFeatures = '';

    let template = `
    <div class="modal-dialog-scrollable">
        <div class="modal-content">
            <div class="msg-head">
                ${chatFeatures}
                <div class="row">
                    <div class="col-12 chat-headers">
                        <div class="d-flex align-items-center">
                            <span class="chat-icon">
                                <img class="img-fluid" src="https://mehedihtml.com/chatbox/assets/img/arroleftt.svg" alt="image title">
                            </span>
                            <div class="flex-shrink-0">
                                <img class="img-fluid" src="${image}" alt="user img">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="nameandsetting">
                                    <h3>${name}</h3>
                                    <div class="skdropdown btn-group" style="display: none;">
                                        <button type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a href="#" onclick="scheduleMsg(${id})" class="dropdown-item" role="button">Manage scheduled messages</a>
                                            <a href="/owner/chat/quick-replies" class="dropdown-item" role="button">Quick replies</a>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="msg-body" id="msg-body"></div>
            </div>
            <div class="send-box">
                <form id="sendMessage">
                    <input type="text" class="form-control input-field" aria-label="message…" placeholder="Write message…" name="message">
                    <input type="text" class="reciver_id" name="reciver_id" value="${id}" hidden>
                    <button type="submit" disabled onclick="sendMessage(event)">
                        <i class="fa fa-paper-plane" aria-hidden="true"></i> Send
                    </button>
                </form>
            </div>
        </div>
    </div>`;
    
    chatHeader.innerHTML = template;
    scrollToBottoms();
}

// Popup functions
function sendMoney(userId) {
    const popup = createPopup(
        'Send Money', 
        `<div class="form-group">
            <label>Amount ($)</label>
            <input type="number" class="form-control" id="sendAmount" placeholder="Enter amount" min="1" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Note (Optional)</label>
            <input type="text" class="form-control" id="sendNote" placeholder="Add a note">
        </div>`,
        'Send',
        () => {
            const amount = document.getElementById('sendAmount').value;
            const note = document.getElementById('sendNote').value;
            
            if (!amount) {
                alert('Please enter an amount');
                return;
            }
            
            // AJAX call to send money
            fetch(site_url + '/send-money', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: userId,
                    amount: amount,
                    note: note
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Money sent successfully!');
                    closePopup();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending money');
            });
        }
    );
    document.body.appendChild(popup);
}

function requestMoney(userId) {
    const popup = createPopup(
        'Request Money', 
        `<div class="form-group">
            <label>Amount ($)</label>
            <input type="number" class="form-control" id="requestAmount" placeholder="Enter amount" min="1" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Reason (Optional)</label>
            <input type="text" class="form-control" id="requestReason" placeholder="Add a reason">
        </div>`,
        'Request',
        () => {
            const amount = document.getElementById('requestAmount').value;
            const reason = document.getElementById('requestReason').value;
            
            if (!amount) {
                alert('Please enter an amount');
                return;
            }
            
            // AJAX call to request money
            fetch(site_url + '/request-money', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: userId,
                    amount: amount,
                    reason: reason
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    alert('Money request sent successfully!');
                    closePopup();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while requesting money');
            });
        }
    );
    document.body.appendChild(popup);
}

function inviteUser(userId) {
    const popup = createPopup(
        'Invite User', 
        `<div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" id="inviteName" placeholder="Enter name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" id="inviteContact" placeholder="Enter email" required>
        </div>`,
        'Send Invite',
        () => {
            const contact = document.getElementById('inviteContact').value;
            const name = document.getElementById('inviteName').value;
            
            if (!contact) {
                alert('Please enter an email');
                return;
            }

            if (!name) {
                alert('Please enter name');
                return;
            }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(contact)) {
                alert("Please enter a valid email address.");
                return;
                //emailInput.focus();
            }
            
            // AJAX call to invite user
            fetch(site_url + '/invite-user', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: userId,
                    contact: contact,
                    name: name
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    alert('Invitation sent successfully!');
                    closePopup();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while sending invitation');
            });
        }
    );
    document.body.appendChild(popup);
}

function supportMessage(userId) {
    const popup = createPopup(
        'Contact Support', 
        `<div class="form-group">
            <label>Describe your issue</label>
            <textarea class="form-control" id="supportMessage" rows="4" placeholder="Please describe your issue in detail" required></textarea>
        </div>`,
        'Submit',
        () => {
            const message = document.getElementById('supportMessage').value;
            
            if (!message) {
                alert('Please describe your issue');
                return;
            }
            
            // AJAX call to submit support request
            fetch(site_url + '/submit-support', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: userId,
                    message: message
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    alert('Support request submitted successfully!');
                    closePopup();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting support request');
            });
        }
    );
    document.body.appendChild(popup);
}

// Helper function to create popup
function createPopup(title, content, buttonText, callback) {
    const popup = document.createElement('div');
    popup.className = 'popup-overlay';
    popup.innerHTML = `
        <div class="popup-content">
            <div class="popup-header">
                <h3>${title}</h3>
                <span class="close-popup" onclick="closePopup()">&times;</span>
            </div>
            <div class="popup-body">
                ${content}
            </div>
            <div class="popup-footer">
                <button type="button" class="btn btn-secondary" onclick="closePopup()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="this.popupCallback()">${buttonText}</button>
            </div>
        </div>
    `;
    
    // Store the callback in the button element
    const submitButton = popup.querySelector('.btn-primary');
    submitButton.popupCallback = callback;
    
    return popup;
}

function closePopup() {
    const popup = document.querySelector('.popup-overlay');
    if (popup) {
        popup.remove();
    }
}

// Existing functions
function scrollToBottoms() {
    $("#msg-body").scrollTop(10);
}

function scheduleMsg(id) {
    let data = btoa(id);
    var url = '/owner/chat/scheduled-message/';
    window.location.href = url + data;
}

function chatSetting() {
    document.getElementById("overlay").style.display = "block";
    document.getElementById("popupDialog").style.display = "block";
}