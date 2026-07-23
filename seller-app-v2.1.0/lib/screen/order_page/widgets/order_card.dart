// ignore_for_file: deprecated_member_use

import 'package:flutter/material.dart';
import 'package:hyper_local_seller/l10n/app_localizations.dart';
import 'package:hyper_local_seller/utils/time_utils.dart';
import 'package:hyper_local_seller/widgets/custom/custom_buttons.dart';
import 'package:hyper_local_seller/utils/ui_utils.dart';
import 'package:hyper_local_seller/widgets/custom/custom_network_image.dart';
import 'package:hyper_local_seller/extensions/l10n_extensions.dart';
import 'package:hyper_local_seller/screen/order_page/utils/pickup_utils.dart';

class OrderCard extends StatelessWidget {
  final Map<String, dynamic> data;
  final ScreenType screenType;
  final Function(String status)? onStatusUpdate;

  const OrderCard({
    super.key,
    required this.data,
    required this.screenType,
    this.onStatusUpdate,
  });

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final l10n = AppLocalizations.of(context);
    final status = (data['status'] ?? '').toString().toLowerCase();

    // Use centralized status configuration
    final statusConfig = PickupUtils.getOrderStatusConfig(status, context);
    final statusColor = statusConfig.textColor;
    final statusBgColor = statusConfig.bgColor;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        // Product Info
        Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildImage(),
            SizedBox(width: UIUtils.gapMD(screenType)),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          data['title'] ?? '',
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                          style: TextStyle(
                            fontSize: UIUtils.body(screenType),
                            fontWeight: UIUtils.bold,
                          ),
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 4,
                        ),
                        decoration: BoxDecoration(
                          color: statusBgColor,
                          borderRadius: BorderRadius.circular(4),
                        ),
                        child: Text(
                          statusConfig.label,
                          style: TextStyle(
                            fontSize: UIUtils.caption(screenType),
                            color: statusColor,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    '${l10n?.qtyWithCount(data['quantity']) ?? 'Qty: ${data['quantity']}'} × ${data['subtotal']}',
                    style: TextStyle(
                      fontSize: UIUtils.caption(screenType),
                      color: Colors.grey.shade600,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),

        const SizedBox(height: 12),

        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              l10n?.deliveryType ?? 'Delivery Type: ',
              style: TextStyle(
                fontSize: UIUtils.caption(screenType),
                color: theme.textTheme.bodySmall?.color,
              ),
            ),
            Text(
              data['delivery_type']?.toString().toLowerCase() == 'pickup'
                  ? (l10n?.translateEnum('pickup') ?? 'Pickup')
                  : (data['isRushOrder'] == true
                      ? (l10n?.rushDelivery ?? 'Rush Delivery')
                      : (l10n?.standardDelivery ?? 'Standard Delivery')),
              style: TextStyle(
                fontSize: UIUtils.caption(screenType),
                color: data['delivery_type']?.toString().toLowerCase() == 'pickup'
                    ? Colors.green
                    : Colors.orange,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        ),

        const SizedBox(height: 6),

        Row(
          mainAxisAlignment: MainAxisAlignment.end,
          children: [
            Text(
              TimeUtils.formatTimeAgo(
                data['created_at'],
                context,
                type: TimeFormatType.order,
              ),
              style: TextStyle(
                fontSize: UIUtils.caption(screenType),
                color: theme.textTheme.bodySmall?.color,
              ),
            ),
          ],
        ),


        // Buttons / Status Badge
        if (status == 'pending' ||
            status == 'awaiting_store_response') ...[
          const SizedBox(height: 10),
          Row(
            children: [
              Expanded(
                child: SecondaryButton(
                  text: l10n?.reject ?? 'Reject',
                  onPressed: () => onStatusUpdate?.call('reject'),
                  foregroundColor: Colors.red,
                  borderColor: Colors.red,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: PrimaryButton(
                  text: l10n?.accept ?? 'Accept',
                  onPressed: () => onStatusUpdate?.call('accept'),
                  backgroundColor: Colors.green,
                ),
              ),
            ],
          ),
        ] else ...[
          const SizedBox(height: 10),
          Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(vertical: 10),
            decoration: BoxDecoration(
              color: statusBgColor,
              borderRadius: BorderRadius.circular(8),
              border: Border.all(
                color: statusColor.withValues(alpha: 0.3),
                width: 1,
              ),
            ),
            child: Center(
              child: Text(
                statusConfig.label,
                style: TextStyle(
                  fontSize: UIUtils.body(screenType),
                  color: statusColor,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
          ),
        ],
      ],
    );
  }

  Widget _buildImage() {
    return ClipRRect(
      borderRadius: BorderRadius.circular(UIUtils.radiusSM(screenType)),
      child: CustomNetworkImage(
        imageUrl: data['image'] ?? '',
        width: UIUtils.avatarXL(screenType),
        height: UIUtils.avatarXL(screenType),
        fit: BoxFit.cover,
      ),
    );
  }
}
