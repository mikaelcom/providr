/**
 * Features voting:
 *  - user clicks on the feature voting icon
 *  - we ask for its confirmation and mostly inform him about the fact he is voting for the feature
 *  - and we invite him to fill in its email so he'll be noticed by email about the feature being published (is the user is logged in, we automatically fill in the field)
 *  - voting is possible only once per user (IP)
 */
(function ($, bootstrap, bootbox) {
    'use strict';

    let dialog;
    function voteForFeature(event) {
        event.preventDefault();
        let type = $(this).data('type');
        /**
         * callbacak for confirmation button
         */
        function voteForFeatureResult() {
            gaTimingStart('vote', 'vote-for-feature');
            $.post({
                url: $('.bootbox #voteForFeature-form').attr('action'),
                data: $('.bootbox #voteForFeature-form').serialize()
            }).then(handleVoteForFeature);
        }
        /**
         * callback when vote is saved with success
         */
        function handleVoteForFeature(response, status) {
            gaTimingEnd('vote', 'vote-for-feature', type);
            if (status === 'success' && typeof response.content === 'object') {
                for (let index in response.content) {
                    $('.features > div > div > div .voting[data-type="' + index + '"] span').text(response.content[index]);
                }
                gaEvent('vote', 'vote-for-feature', type, 2);
            }
        }
        /**
         * open dialog
         */
        dialog = bootbox.dialog({
            title: 'Vote for the feature: <span class="text-navy">' + $(this).data('title') + '</span>',
            message: $('#voteForFeature-modal').html().replace(/__feature__/g, type).replace(/method="post"/, 'method="post" onsubmit="$(\'.confirmVote\').click();return false;"'),
            buttons: {
                cancel: {
                    label: 'Cancel',
                    className: 'btn btn-default'
                },
                confirm: {
                    label: 'I vote for this feature!',
                    className: 'btn btn-primary confirmVote',
                    callback: voteForFeatureResult
                }
            }
        });
        gaEvent('vote', 'click-on-feature', type, 1);
        return false;
    }
    $('.features > div > div > div .voting').click(voteForFeature);
})(require('jquery'), require('bootstrap'), require('bootbox/src/bootbox.all'));
