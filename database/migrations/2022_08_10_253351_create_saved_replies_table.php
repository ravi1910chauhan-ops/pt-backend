<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSavedRepliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('saved_replies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('message');
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
            $table->unsignedInteger('deleted_at')->nullable();
        });

        DB::table('saved_replies')->insert(
            [
                [
                    'name' => "Add to Whatsapp",
                    'message' => "Added. Welcome to the group!",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Backed up scanning",
                    'message' => "Please give it a little more time to get scanned in. We apologize for this inconvenience. We are working hard to get everyone's packages scanned in.
Also, to minimize/eliminate human error when receiving your items, please upload all tracking #s to the Order Management tab (if you have not done so already). Thank you!",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Coins shipping label",
                    'message' => "Shipping label(s) attached. Please ship out as soon as possible. Please make sure to get a receipt from UPS when you drop off the package!
Please do not open the shipping box in which the coin was originally delivered. Thank you.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Didn’t fill out the form",
                    'message' => "We will do our best to keep your item(s), however, we cannot promise.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "How long does it take to get paid",
                    'message' => "Checks are processed every 3-4 business days.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Item missing",
                    'message' => "Hi, I am sorry about the missing items. I would advise that you contact the retailer and/or shipper first to see if they shipped the correct quantity of items. If you get confirmation that they did indeed send the correct quantity, please let us know so we can help get this resolved. Also, make sure that the remaining of your shipment was not sent with a different tracking number (orders do get split up sometimes). Let us know the outcome, so we can resolve this. Thank you!",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Items not received",
                    'message' => "Please reach out to the vendor regarding this package as we never received it. UPS doesn't scan every item when they drop it off, they drop off in bulk. So sometimes items don't get delivered even though the tracking says it was delivered.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Shipping label",
                    'message' => "Thank you for your order(s)! Shipping label(s) attached. Please send out as soon as possible and make sure the box(es) and shipping label(s) are taped well. Please make sure to get a receipt from UPS when you drop off the package!
Please DO NOT send any damaged products as they will have to be returned.
Thank you.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "Upload order confirmation",
                    'message' => "Please attach a copy of your order confirmation and the tracking number to this ticket.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
                [
                    'name' => "We will ship back",
                    'message' => "Thank you. We will ship out shortly.",
                    'created_at' => time(),
                    'updated_at' => time(),
                ],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('saved_replies');
    }
}
