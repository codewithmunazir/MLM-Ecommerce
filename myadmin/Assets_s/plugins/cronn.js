$(document).ready(function() {
    // Create Silver User
    $('#create_silver').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_silver',
            type: 'POST',
            success: function() {
                alert('Action executed: Make Silver user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Gold User
    $('#create_gold').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_gold',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Gold user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Diamond User
    $('#create_dimond').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_dimond',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Diamond user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Crown User
    $('#create_crown').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_crown',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Crown user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Paradise User
    $('#create_paradise').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_paradise',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Paradise user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Generate Royal Income
    $('#generate_royal_income').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/generate_royal_income',
            type: 'POST',
            success: function() {
                alert('Action executed: Insert or Generate Royal income successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Reward User
    $('#create_reward').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/create_reward_innncome',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Reward user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Create Reward Income
    

    // Create Fastest Reward User
    $('#fastest_reward').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/fastest_reward',
            type: 'POST',
            success: function() {
                alert('Action executed: Create Fastest user successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });

    // Insert Fastest Monthly Income
    $('#insert_fatest_monthly_income').on('click', function() {
        $.ajax({
            url: main_base_Urll + 'home/insert_fatest_monthly_income',
            type: 'POST',
            success: function() {
                alert('Action executed: Insert Monthly income successfully!');
            },
            error: function() {
                alert('An error occurred while executing the action.');
            }
        });
    });
});
