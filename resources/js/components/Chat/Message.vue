<template>
    <div class="chat"  :senderid="data.from_user_id"   v-bind:class="{ 'chat-left' : (data.from_user_id ==this.user_id) }" >
        <div class="direct-chat-infos chat-avatar">
              <a class="avatar m-0" >
                  <img :src="this.photouser"   v-if="data.from_user_id==this.user_id"   :alt="data.userName" class="direct-chat-img" height="36" width="36" />
                     <img :src="this.photowith"   v-if="data.from_user_id!=this.user_id"  :alt="data.userName" class="direct-chat-img"  height="36" width="36"/>
             </a>
             <!--  <span class="direct-chat-name ">{{ data.userName }}</span> -->

      </div>

      <div class="chat-body">
        <div class="chat-message" v-if="data.type == 'text'">
            {{ data.message }}
               <!-- <small class="chat-time"><span class="bx bx-time"></span>{{ data.created_at }}</small> -->
                <small class="chat-time"><span class="fa fa-time"></span>
                  <timeago :datetime="data.created_at" :format="formatTime" :auto-update="30" />
                   </small>
        </div>

    </div>


    </div>
</template>

<script>

     import moment from 'moment'
    export default {
        name: "Message",
         props: ['user_id','data', 'photowith', 'photouser','url','previousdatelist'],
        // props: {
        //     data: {
        //         type: Object,
        //         default: function () {
        //             return {
        //                 message: "this is Message Content",
        //                 userName: "User Name",
        //                 type:null,
        //                 file_format:null,
        //                 file_path: "",
        //                 from_user_id:0,
        //                 to_user_id:0,
        //                 created_at: "Created At",
        //             }
        //         }
        //     },
        //    currentAuth:null,
        //    photowith:null,

        // }
        data() {
            return {

           created_at:this.getDate()

       }
     },
        methods: {
            getDate() {
                  var utcTime = new Date(this.data.created_at);
                  return   utcTime;
                  return    moment.utc(utcTime).fromNow();

            },
                formatTime(time) {
  const d = new Date(time)
  return d.toLocaleString()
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
                      $('#chat_content_div').find($('.chat__msg-day-title')).text() ==
                      'Today') {
                      return '';
                  }

                  if ($.inArray(timelineDate,this.previousdatelist) === -1) {
                      //only new timeline will be added
                      timeLineEle = timeLineEleContent;
                      this.previousdatelist.push(timelineDate);
                  } else if (needToRemoveOldTimeline) {
                      //new timeline will be added and old will be REMOVED
                      let oldTimeLineEle = $('#chat_content_div').
                          find('.' + timelineDateClass);
                      if (oldTimeLineEle.length) {
                          $('.' + timelineDateClass).remove();
                          timeLineEle = timeLineEleContent;
                      }
                  }
                  return timeLineEle;

            },


          },
           mounted() {
     // this.addTimeLineEle(this.data.created,true);
           },

    }
</script>

<style scoped>

</style>
