
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');
import Vue from 'vue'

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

import DatePicker from 'ant-design-vue/lib/date-picker';
import 'izitoast/dist/css/iziToast.css'
import VueIziToast from 'vue-izitoast'
  import axios from 'axios'
  import moment from 'moment'
import lozad from 'lozad'
import VueTimeago from 'vue-timeago'
import vSelect from "vue-select"
import "vue-select/dist/vue-select.css";
  import Antd from 'ant-design-vue'
import Pace from 'pace-js'
//require('pace-js/themes/blue/pace-theme-minimal.css')　
 require('pace-js/themes/blue/pace-theme-flash.css')　
// require('pace-js/themes/blue/pace-theme-center-atom.css')　
import ScrollLoader from './plugin-entry'


Vue.use(VueTimeago, {
  name: 'Timeago',
  locale: 'ar',
  locales: {
    ar: require('vue-timeago/node_modules/date-fns/locale/ar')
  }
})







window.Vue = require('vue');

Vue.prototype.trans = (key) => {
    return _.get(window.trans, key, key)
}
Vue.config.productionTip = false



Vue.config.devtools = true


window.flashVue = new Vue()
Vue.use(VueIziToast)
//Vue.use(VueSweetalert2)

// Vue.use(DatePicker)
// Vue.use(DatePick)

Vue.component("v-select", vSelect);
Vue.use(Antd)
Vue.use(ScrollLoader)
Pace.options = {
  ajax: false,
   document: false,
  restartOnPushState: false,
  restartOnRequestAfter: false
}


// Pace.start();
const observer = lozad();

 Vue.component('notifications-privlige', require('./components/Notification/NotificationsDemo.vue').default);
 Vue.component('notifications', require('./components/Notification/NotificationsDropdown.vue').default);

Vue.component('chat-custom', require('./components/Chat/ChatCustomsComponent.vue').default);
 import Message from "./components/Chat/Message.vue";
var enable_Chat=false;
  if (EnableChat!=undefined) {
    enable_Chat=EnableChat;
  }
  var enable_Notifcation=false;
  if (EnableNotifcation!=undefined) {
    enable_Notifcation=EnableNotifcation;
  }

if (document.getElementById("appel")) {
    const vmpassReset = new Vue({
        el: '#appel',
        mounted: function () { },
        data: {},
        methods: {}
    });
}




     window.format = function (dateTime, format = 'DD-MMM-YYYY') {
        return moment(dateTime).format(format);
    };
    window.getLocalDate = function (dateTime, format = 'hh:mma') {
        if (isUTCTimezone == '0'){
            return  moment(dateTime).format(format);
        }

        let date = moment(dateTime).utc(dateTime).local();
        return date.calendar(null, {
            sameDay: format,
            lastDay: '[Yesterday]',
            lastWeek: 'M/D/YY',
            sameElse: 'M/D/YY',
        });
    };

    window.getChatMagTimeInConversation = function (
        dateTime, format = 'h:mma') {

        if (isUTCTimezone == '0'){
            return  moment(dateTime).format(format);
        }

        return moment.utc(dateTime).local().format(format);
    };

    window.getCalenderFormatForLastSeen = function (
        dateTime, format = 'hh:mma', needToConvertLocalDate = 1) {
        let date = (needToConvertLocalDate) ? moment(dateTime).
            utc(dateTime).
            local() : moment(dateTime);
        return date.calendar(null, {
            sameDay: '[Today], ' + format,
            lastDay: '[Yesterday], ' + format,
            lastWeek: 'dddd, ' + format,
            sameElse: function () {
                if (moment().year() === moment(dateTime).year()) {
                    return 'MMM D, ' + format;
                } else {
                    return 'MMM D YYYY, ' + format;
                }
            },
        });
    };

    window.getCalenderFormatForTimeLine = function (dateTime) {
        return moment(dateTime).utc(dateTime).local().calendar(null, {
            sameDay: '[Today]',
            lastDay: '[Yesterday]',
            lastWeek: 'dddd, MMM Do',
            sameElse: function () {
                if (moment().year() === moment(dateTime).year()) {
                    return 'dddd, MMM Do';
                } else {
                    return 'dddd, MMM Do YYYY';
                }
            },
        });
    };

if (document.getElementById("app_el")) {
    const VueDashboard = new Vue({
        el: '#app_el',
         components: {
            'chat-message':Message
        },
        //props: ['auth'],
        data() {
            return {
                previousDate: [], // { body , componentName }
                messageList: [], // { body , componentName }
                messageContent: "",
                chatLists: [],
                user_id: USER_ID,
                room_group:null,
                room_id:null,
                conversation_type:null,
                chatWith: null, // user
                currentUser: window.Laravel.user,
                activeUsers: [],
                notificationsSounds: ['slack.mp3', 'messenger.mp3', 'sound1.mp3'],
                typingUser: null,
                isTyping: false,
                typingTimer: false,
                URLFile: APP_URL,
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

          // jQuery(this.messageContent).emojioneArea();

           if (enable_Chat) {
            this.scrollToBottom()
            this.getifSpecial()
            //this.getChatLists()

            window.Echo.join(`ChatMessage.${this.currentUser.id}`).listen('SendMessage', (event) => {

              console.log("event.type")
              console.log(event)
               console.log("event.type")
              if (this.chatWith && event.message.from_user_id == this.chatWith.id) {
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
                                        userName:this.currentUser.name
                                       };


                    this.messageList.push(messagePacket)
               }
                console.log("messagePacket")
                console.log(messagePacket)
                this.fireNotification()
                this.incrementUnseenMessagesCount(event.message.from_user_id)
                this.getChatLists()

            }).listenForWhisper('typing', user => {

                //   if (user.id==this.chatWith.id) {

                this.typingUser = user;
                 this.isTyping=true;

              // if(this.typingTimer) {
              //           clearTimeout(this.typingTimer);
              //       }

                   // this.typingTimer = setTimeout(() => {
                   //     this.isTyping = false;
                   // }, 1500);


                setTimeout(() => {
                    this.typingUser =  null;
                       this.isTyping = false;

                },1500);

                 //  }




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
          // this.$nextTick(() => {
          //       $(this.$el).find('.chat-message-send').emojioneArea();
          //   });

        }

        },
        updated() {
            this.scrollToBottom()

        },
   created() {
    //         this.scrollToBottom()
    //    Echo.private(`Chat.${this.chatWith.id}`).listenForWhisper(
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
                                        to_user_id:this.chatWith.id,
                                        room_group:this.room_group,
                                        room_id:this.room_id,
                                        conversation_type:this.conversation_type,
                                        userName:this.currentUser.name
                                       };


                this.messageList.push(messagePacket)
                axios.post(APP_URL+`/chat/message/store/${this.chatWith.id}`,messagePacket);
                this.messageContent = ""
                this.markMessagesSeen(this.chatWith)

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
           getifSpecial() {


                if (window.room_group) {
                   this.room_group=window.room_group;
                }
                if (window.room_id) {
                  this.room_id=window.room_id;
                }

                if (window.conversation_type) {
                  this.conversation_type=window.conversation_type;
                }

             },
            getChatLists() {

               var url=APP_URL+'/chat/chatuser';
              if (this.room_id>0) {
             var url=APP_URL+`/chat/room/users/${this.room_id}/${this.room_group}`;
              }

                   axios.get(url).then(response => {
                    this.chatLists = response.data;
                    })


            },

     read() {
      axios.post(APP_URL+`/session/${this.friend.session.id}/read`);
      },
  chat(chat) {

   this.previousDate =[];
   this.chatWith = chat;

         $('.chat-sidebar-list > li ').removeClass('active');
         $('#element_uesr_'+chat.id).addClass('active');
         //$('.chat-message-send').emojioneArea();
          //$(".chat-message-send").data("emojioneArea").showPicker();
 // let timeLineEle = addTimeLineEle(
 //                data.created_at,
 //                needToRemoveOldTimeline,
 //            );


 var  chatArea = $(".chat-area"),
  chatStart = $(".chat-start");
  chatStart.addClass("d-none");
      chatArea.removeClass("d-none");

 $('#chat_area_content').removeClass('d-none');
             // $('#chat-window-wrapper').empty();

            var url=APP_URL+`/chat/chatuser/messages_between/${chat.id}`;
            if (this.room_id>0) {
            var url=APP_URL+`/chat/chatuser/room/messages_betweenRoom/${chat.id}/${this.room_group}/${this.room_id}`;
              }


                // get messages between auth and user
                axios.get(url).then(response => {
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
                                userName: message_i.from_user_id == this.currentUser.id ? this.currentUser.name : this.chatWith.name
                            })
                    })




                })

                // mark the selected user
                this.chatLists.forEach((user_i, index) => {
                    if (user_i.id == chat.id)
                        this.chatLists[index].selected = true
                    else
                        this.chatLists[index].selected = false
                });





                this.markMessagesSeen(chat)

const self=this;
    // $(".chat-message-send").emojioneArea({
    //     events: {
    //         keypress: function (editor, event) {
    //             if(event.which == 13){
    //                 console.log('event:keypress');
    //               self.sendMessage(event);
    //                // $(this).trigger('keydown');
    //              }
    //         },
    //     }
    // });


            },


            markMessagesSeen(user) {

                 const self=this;

          var url=APP_URL+`/chat/chatuser/markMessagesSeen/${self.chatWith.id}`;
            if (this.room_id>0) {
            var url=APP_URL+`/chat/chatuser/markMessagesSeenRoom/${self.chatWith.id}/${this.room_id}/${this.room_group}`;
              }


            axios.post(url);
                this.chatLists.every((user_i, index) => {
                    if (user_i.id == user.id) {
                        this.chatLists[index].unseen_msg_cnt = 0
                        return false
                    }
                    return true
                })
            },
            incrementUnseenMessagesCount(from_user_id) {
                this.chatLists.forEach((user_i, index) => {
                    if (user_i.id == from_user_id) {
                        this.chatLists[index].unseen_msg_cnt++
                        return false
                    }
                    return true
                })
            },
            sendTypingEvent() {

              //  this.isTyping=true;
                window.Echo.join(`ChatMessage.${this.chatWith.id}`)
                    .whisper('typing', this.currentUser);
            console.log('typing')
            // Echo.join('chat')
            //         .whisper('typing', this.currentUser);

    // Echo.private(`Chat.${this.chatWith.id}`).listenForWhisper(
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
            addTimeLineEle (
        created_at, needToRemoveOldTimeline = true){

                let timelineDate = getCalenderFormatForTimeLine(created_at);
                  let timelineDateClass = (timelineDate.split(' ')).join('_').
                      replace(',', '');
                  let timeLineEle = '';
                  let timeLineEleContent = '<div class="chat__msg-day-divider d-flex justify-content-center ' +
                      timelineDateClass + '">\n' +
                      '               <span class="chat__msg-day-title">' + timelineDate +
                      '</span>\n' +
                      '          </div>';

                  if (timelineDate == 'Today' &&
                      $('.chat-conversation').find($('.chat__msg-day-title')).text() ==
                      'Today') {
                      return '';
                  }

                  if ($.inArray(timelineDate,this.previousDate) === -1) {
                      //only new timeline will be added
                      timeLineEle = timeLineEleContent;
                      this.previousDate.push(timelineDate);
                  } else if (needToRemoveOldTimeline) {
                      //new timeline will be added and old will be REMOVED
                      let oldTimeLineEle = $('.chat-conversation').
                          find('.' + timelineDateClass);
                      if (oldTimeLineEle.length) {
                          $('.' + timelineDateClass).remove();
                          timeLineEle = timeLineEleContent;
                      }
                  }
                  return timeLineEle;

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
    });
}


