<template>
<div class="widget-chat-appremnt widget-chat-card">
<!--
<button class="btn btn-primary chat-demo-button glow px-1"><i class="livicon-evo"
    data-options="name: comments.svg; style: lines; size: 24px; strokeColor: #fff; autoPlay: true; repeat: loop;"></i></button> -->

  <div class="widget-chat widget-chat-messages d-none1" >
  <div class="card mb-0" v-if="chatwith">
    <div class="card-header border-bottom p-0">
      <div class="media m-75">
        <a href="JavaScript:void(0);">
          <div class="avatar mr-75">
            <img :src="chatwith.photo" alt="avtar images" width="32"
              height="32">
            <span v-bind:class="{'avatar-status-online': (activeUsers.map(u => u.id).includes(chatwith.id)),'avatar-status-offline':(!activeUsers.map(u => u.id).includes(chatwith.id)) }"></span>
          </div>
        </a>
        <div class="media-body">
          <h6 class="media-heading mb-0 pt-25"><a href="javaScript:void(0);">{{ chatwith.name }}</a></h6>
         <!--  <span class="text-muted font-small-3">Active</span> -->
        </div>

       <!--   <span class="shadow-sm badge badge-pill badge-primary" v-if="user.unseen_msg_cnt && user.unseen_msg_cnt > 0" ><i class="bx bx-comment-dots"></i> {{ user.unseen_msg_cnt }} </span> -->
        <div class="chat-header-icons">
         <!--   <span class="chat-icon-favorite" v-if="typingUser">
                {{ typingUser.name }}   is typing...
            </span> -->

            <span class="chat-icon-favorite" v-if="isTyping">
            جاري  الكتابة...
            </span>
         </div>
        <i class="bx bx-x widget-chat-close float-right my-auto cursor-pointer"></i>
      </div>
    </div>
    <div class="card-body   widget-chat-scroll widget-chat-container ">
      <div class="chat-content chat-container direct-chat-messages">

              <message :key="Math.random().toString()" v-for="message in messageList"
                       :user_id="auth.id"
                       :photouser="auth.photo"
                       :photowith="chatwith.photo"
                       :url="URLFile"
                       :data="message">

              </message>

       <!--  <div class="badge badge-pill badge-light-secondary my-1">today</div> -->


      </div>
    </div>
        <div class="card-footer chat-footer border-top px-2 pt-1 pb-0 mb-1">
          <div class="d-flex align-items-center"  action="javascript:void(0);">
                <i class="bx bx-face cursor-pointer"></i>
               <input type="text"
                  v-model="messageContent"
                   name="messageContent"
                  v-on:keydown="sendMessage($event)"
                  v-model.trim="messageContent"
                 class="form-control chat-message-send mx-1" placeholder="Type your message here...">
                    <button type="button"  v-on:click="sendMessage($event)" class="btn btn-primary glow send d-lg-flex"><i class="bx bx-paper-plane"></i>
                     <span class="d-none d-lg-block ml-1">ارسال </span>
                   </button>


                 </div>

       </div>


  </div>
</div>

</div>
</template>

<script>

    import Message from "./Message";
    import axios from 'axios'



    export default {
        name:"chat-appointment",
        components: {
            Message
        },
        props: ['auth','chatwith','chat_with_id', 'room_group', 'room_id','conversation_type'],
  //  props: {
  //   chatwith: {
  //     type: Array
  //   },
  //     auth: {
  //     type: Object,
  //     default: (()=>{})
  //   },
  //   chat_with_id: {
  //     type: Number,
  //     default: 0,
  //   },
  //  room_group: {
  //     type: String,
  //     default:'',
  //   },
  //     room_id: {
  //     type: Number,
  //     default:0,
  //   },
  //     conversation_type: {
  //     type: String,
  //     default:'',
  //   },
  // },

        data() {
            return {
                messageList: [], // { body , componentName }
                messageContent: "",
                users: [],
                user_id: USER_ID,
                // chatwith:{
                //   id:0,
                //   name:"",
                //   photo:"",
                //   socket_id:"",
                //   online:"",
                // }, // user
                activeUsers: [],
                notificationsSounds: ['slack.mp3', 'messenger.mp3', 'sound1.mp3'],
                typingUser: null,
                isTyping: false,
                typingTimer: false,
                //conversation_type:'special',
                URLFile:APP_URL,
                timeout: '',
                fileinfo: {
                   type:null,
                   file_path:null,
                   file_format:null,
                   file_name:null,
                },
            }
        },
        mounted() {

            this.scrollToBottom()
            // this.getchatwith()


                   this.getUsers()


            window.Echo.join(`ChatMessage.${this.auth.id}`).listen('SendMessage', (event) => {
                if (this.chatwith && event.message.from_user_id == this.chatwith.id) {
                    // User A , B , C -- if B send to A # B -> A
                    // it will appear that C and B send the same message to A # B -> A & C -> A
                    // this if statement avoid this # only B -> A
        // console.log(event.message)

                    var messagePacket={
                                        message:event.message.message,
                                        type:event.message.type,
                                        file_path:event.message.file_path,
                                        file_format:event.message.file_format,
                                        created_at:   event.message.created_at,
                                        from_user_id:event.message.from_user_id,
                                        to_user_id:event.message.to_user_id,
                                        userName:this.auth.name
                                       };


                    this.messageList.push(messagePacket)
                }

                this.fireNotification()
                this.incrementUnseenMessagesCount(event.message.from_user_id)

            }).listenForWhisper('typing', user => {

                   if (user.id==this.chatwith.id) {

                this.typingUser = user;
                 this.isTyping=true;

    if(this.typingTimer) {
                        clearTimeout(this.typingTimer);
                    }

                   this.typingTimer = setTimeout(() => {
                       this.isTyping = false;
                   }, 1500);


                setTimeout(() => {
                    this.typingUser =  null;

                },1500);

                   }




            })

            window.Echo.join('chat')
                .here(activeUsers => {
                    this.activeUsers = activeUsers
                    // console.log("===activeUsers==");
                    // console.log(activeUsers);
                    //  console.log("===activeUsers==");
                })
                .joining(user => {

                    // console.log("===joininguser==");
                    // console.log(user);
                    //  console.log("===joininguser==");
                    this.activeUsers.push(user)
                })
                .leaving(user => {

                   // console.log("===leavingguser==");
                   //  console.log(user);
                   //   console.log("===leavingguser==");

                    this.activeUsers = this.activeUsers.filter(u => u.id != user.id);
                })
               // console.log("===activeUsersLAST==");
               //  console.log(this.activeUsers);
               // console.log("===activeUsersLAST==");
              this.selectUser()
        },
        updated() {
            this.scrollToBottom()

        },
   created() {
    //         this.scrollToBottom()
    //    Echo.private(`Chat.${this.chatwith.id}`).listenForWhisper(
    //   "typing",
    //   e => {
    //     this.isTyping = true;
    //     setTimeout(() => {
    //       this.isTyping = false;
    //     }, 2000);
    //   }
    // );


        },
        methods: {

            sendMessage(event) {

           if(event.keyCode === 13){
                if (this.messageContent.length > 0) {
                              var messagePacket=
                                {
                                        message:this.messageContent,
                                        type:'text',
                                        file_path:null,
                                        file_format:null,
                                        created_at:  this.current_date,
                                        from_user_id:this.user_id,
                                        to_user_id:this.chatwith.id,
                                        room_group:this.room_group,
                                        room_id:this.room_id,
                                        conversation_type:this.conversation_type,
                                        userName:this.auth.name
                                       };



                this.messageList.push(messagePacket)
                axios.post(APP_URL+`/chat/message/store/${this.chatwith.id}`,messagePacket);
                this.messageContent = ""
                this.markMessagesSeen(this.chatwith)

                    this.scrollToBottom();
                }else{
                    alert("Please Enter Your Message.");
                }
            }else{
                if((event.keyCode != 116) && (event.keyCode != 82 && !event.ctrlKey)){

                        this.sendTypingEvent();
                    // this.socket.emit('typing', {typing:'typing...',socket_id:this.cChat.socket_id});
                   // clearTimeout(this.timeout);
                   // this.timeout = setTimeout(this.timeoutFunction, 500);
                }
            }

              //  if (!this.messageContent) return



            },
            scrollToBottom() {
                if ($(".direct-chat-messages")[0])
                    $('.direct-chat-messages').scrollTop($(".direct-chat-messages")[0].scrollHeight);
            },
            getUsers() {
                axios.get(APP_URL+`/chat/chatuser/${this.chatwith.id}`).then(response => {
                    this.users = response.data;
                })
            },
  selectUser() {
               // this.chatwith = user;

   // $('.chat-sidebar-list > li ').removeClass('active');
   //      $('#element_uesr_'+user.id).addClass('active');

                // get messages between auth and user
                axios.get(APP_URL+`/chat/chatuser/room/messages_between/${this.chatwith.id}/${this.room_group}/${this.room_id}`).then(response => {
                    this.messageList = []
                    response.data.forEach(message_i => {
                        this.messageList.push(
                          {
                                message: message_i.message,
                                type: message_i.type,
                                file_path: message_i.file_path,
                                file_format: message_i.file_format,
                                created_at: message_i.created_at,
                                from_user_id: message_i.from_user_id,
                                to_user_id: message_i.to_user_id,
                                userName: message_i.from_user_id == this.auth.id ? this.auth.name : this.chatwith.name
                            })
                    })
                })

                // mark the selected user
                this.users.forEach((user_i, index) => {
                    if (user_i.id == this.chatwith.id)
                        this.users[index].selected = true
                    else
                        this.users[index].selected = false
                })

                this.markMessagesSeen(this.chatwith)
            },

            markMessagesSeen(user) {

                 const self=this;
            axios.post(APP_URL+`/chat/chatuser/markMessagesSeen/${self.chatwith.id}`);
                this.users.every((user_i, index) => {
                    if (user_i.id == self.chatwith.id) {
                        this.users[index].unseen_msg_cnt = 0
                        return false
                    }
                    return true
                })
            },
            incrementUnseenMessagesCount(from_user_id) {
                this.users.forEach((user_i, index) => {
                    if (user_i.id == from_user_id) {
                        this.users[index].unseen_msg_cnt++
                        return false
                    }
                    return true
                })
            },
            sendTypingEvent() {

              //  this.isTyping=true;
                Echo.join(`ChatMessage.${this.chatwith.id}`)
                    .whisper('typing', this.auth);
            console.log('typing')
            // Echo.join('chat')
            //         .whisper('typing', this.auth);

    // Echo.private(`Chat.${this.chatwith.id}`).listenForWhisper(
    //   "typing",
    //   e => {
    //     this.isTyping = true;
    //     setTimeout(() => {
    //       this.isTyping = false;
    //     }, 2000);
    //   }
    // );


            },
            fireNotification() {
                const sound = this.notificationsSounds[Math.floor(Math.random() * this.notificationsSounds.length)];
                let src =APP_URL+ `/public/sounds/message.mp3`;
                let audio = new Audio(src);
                audio.play();
            },
             startVideoCallToUser (id) {

                Cookies.set('remoteUUID', id);

                window.remoteUUID = id;

                luid = Cookies.get('uuid');
                ruid = Cookies.get('remoteUUID');
                isCaller = true;

                start()
            },

        },
        computed: {
            current_date() {
                let today = new Date();
                let date = today.getFullYear() + '-' + (today.getMonth() + 1) + '-' + today.getDate();
                let time = today.getHours() + ":" + today.getMinutes() + ":" + today.getSeconds();
                return date + ' ' + time;
            }
        }
    }
</script>
